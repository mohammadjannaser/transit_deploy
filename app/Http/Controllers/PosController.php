<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Unit;
use App\Models\Brand;
use App\Models\People;
use App\utils\helpers;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Warehouse;
use App\Models\SaleDetail;
use App\Models\SystemBill;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\ExpiryProduct;
use App\Models\UserWarehouse;
use App\Models\ProductVariant;
use App\Models\PurchaseDetail;
use App\Models\PeopleStatement;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use App\Services\DiscountService;
use App\Services\StatementService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\MoneyAccountStatement;
use App\Services\UniqIdentifierService;
use App\Services\UserAccountWarehouseService;

class PosController extends BaseController
{

    //------------ Create New  POS --------------\\

    public function CreatePOS(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'Sales_pos', Sale::class);

        request()->validate([
            'people_id' => 'required',
            'warehouse_id' => 'required',
            'payment.amount' => 'required',
        ]);

        $item = \DB::transaction(function () use ($request) {

            $helpers = new helpers();
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $order = new Sale;

            $order->is_pos = 1;
            $order->date = Carbon::now();
            $order->date_time = Carbon::now();
            $order->hijri_date = Jalalian::fromDateTime($order->date)->format('Y-m-d)');
            $order->people_id = $request->people_id;
            $order->warehouse_id = $request->warehouse_id;
            $order->tax_rate = $request->tax_rate;
            $order->TaxNet = $request->TaxNet;
            $order->discount = $request->discount;
            $order->shipping = $request->shipping;
            $order->currency_id = $request->generalCurrencyId;
            $order->custom_bill_number = $request->customeBillNumber;
            $order->GrandTotal = $request->GrandTotal;
            $order->billProfit = $request->billProfit;
            $order->discount_symbol = $request->discount_symbol;
            $order->discount_method = $request->discount_symbol == '%' ? 'percentage' : 'fixed';
            $order->discount = DiscountService::setDiscount($order->GrandTotal,$order->discount,$order->discount_method);
            $order->notes = $request->notes;
            $order->statut = 'completed';
            $order->payment_statut = 'unpaid';
            $order->user_id = Auth::user()->id;
            $order->rate = Currency::find($request->generalCurrencyId)->rate;
            $order->save();

            $this->handlePayment($request,$order);

            $data = $request['details'];
           

            foreach ($data as $key => $value) {

                if (isset($value['other_columns']) && is_array($value['other_columns'])) {
                    usort($value['other_columns'], function ($a, $b) {
                        // Ensure both labels are set and are strings
                        $labelA = $a['label'] ?? '';
                        $labelB = $b['label'] ?? '';
                        return strcmp($labelA, $labelB); // Compare strings in a locale-aware manner
                    });
                }
          
                if ($value['is_unique_product_identifier_set'] == 1 && count($value['identifiers']) == $value['quantity'])
                {
                    $profitAndTotalCost['total_cost'] = ProductService::lastPurchaseCost($value);
                    $profitAndTotalCost['profit'] = $value['subtotal'] - $profitAndTotalCost['total_cost'];
                }
                else {
                    $profitAndTotalCost = ProductService::calculateProfit($value);
                }


                $saleDetails = new SaleDetail();
                
                $saleDetails = $saleDetails->prepareData($order,$value,$profitAndTotalCost);

                $order_sales_details_id = SaleDetail::create($saleDetails)->id;

                if (isset($value['is_unique_product_identifier_set'])) {
                    if (isset($value['identifiers']) && is_array($value['identifiers'])) {
                        UniqIdentifierService::handleItendifierOperation($value['identifiers'],
                        $value['product_id'], $request->warehouse_id, $value['product_variant_id'],
                        false, 'sale', $order->id, $order_sales_details_id, $order->Ref, 'saleCreate');
                    }
                }
                

                if ($value['type_product'] === 'service') {
                    $value['sale_unit_id'] = 1;
                } else {

                    $unit = Unit::where('id', $value['sale_unit_id'])->first();
                    ProductService::adjustStock(
                        $value['product_id'],
                        $order->warehouse_id,
                        $value['quantity'],
                        'decrement',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );
                }
            }

            $sale = Sale::findOrFail($order->id);
            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $sale);
            }

            return $order->id;
        }, 10);

        return response()->json(['success' => true, 'id' => $item]);
    }


    private function handlePayment($request,$order){
        $paid_amount = 0;
        $statementCurrency = Currency::findOrFail($request->generalCurrencyId);

        $peopleAccount = StatementService::getPeopleAccount($request->people_id, $request->generalCurrencyId);

        PeopleStatement::create([
            'user_id' => Auth::id(),
            'currency_id' => $request->generalCurrencyId,
            'people_account_id' => $peopleAccount['id'],
            'people_id' => $request->people_id,
            'record_id' => $order->id,
            'warehouse_id' => $order->warehouse_id,
            'type' => 'sale',
            'date' => Carbon::now(),
            'hijri_date' => $order->hijri_date,
            'amount' => $request->GrandTotal,
            'ref' => $order->Ref,
            'description' => $request->notes,
            'debit_or_credit' => 'PayMoney',
            'rate' => $order->rate,
        ]);

       
        if($request['payment']['amount'] > 0)
        {
            $paid_amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency($request['payment']['amount'],
            $request->moneyAccount['currency_id'], $order->currency_id);



            $exchangeAmountInSaleCurrency = 0;
            if($request['exchangeAmount'] > 0)
            {
                $exchange_moneyAccount = MoneyAccount::find($request['exchangeMoneyAccount_id']);
                $exchangeAmountInSaleCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($request['exchangeAmount'],
                $exchange_moneyAccount->currency_id, $order->currency_id);
            }
            $amount_to_be_add_in_paid_amount = $paid_amount - $exchangeAmountInSaleCurrency;
            $order->paid_amount = $amount_to_be_add_in_paid_amount;
            $order->save();

            $peopleStatement = PeopleStatement::create([ 
                'user_id' => Auth::id(),
                'record_id' => $order->id,
                'currency_id' => $statementCurrency->id,
                'people_account_id' => $peopleAccount->id,
                'money_account_id' => $request->moneyAccount['id'],
                'warehouse_id' => $order->warehouse_id,
                'people_id' => $request->people_id,
                'type' => 'sale_payment',
                'date' => Carbon::now(),
                'hijri_date' => $order->hijri_date,
                'amount' => $amount_to_be_add_in_paid_amount,
                'ref' => $order->Ref,
                'description' => $request->notes,
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $statementCurrency->rate
            ]);

            
            if($request['exchangeAmount'] > 0)
            {
                MoneyAccountStatement::create([
                    'currency_id' => $exchange_moneyAccount->currency_id,
                    'money_account_id' => $exchange_moneyAccount->id,
                    'type' => 'return_amount',
                    'date' => Carbon::now(),
                    'hijri_date' => $order->hijri_date,
                    'amount' => $request->exchangeAmount,
                    'ref' => $order->Ref,
                    'record_id' => $order->id,
                    'parent_id' => $peopleStatement->id,
                    'people_id' => $peopleStatement->people_id,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => Currency::find($exchange_moneyAccount->currency_id)->rate,
                ]);
            } 



            MoneyAccountStatement::create([
                'currency_id' => $request->moneyAccount['currency_id'],
                'money_account_id' => $request->moneyAccount['id'],
                'type' => 'sale_payment',
                'date' => Carbon::now(),
                'hijri_date' => $order->hijri_date,
                'amount' => $request->payment['amount'],
                'ref' => $order->Ref,
                'record_id' => $order->id,
                'parent_id' => $peopleStatement->id,
                'people_id' => $peopleStatement->people_id,
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $request->moneyAccount['rate'],
            ]);

        }
    }

    //------------ Get Products--------------\\

    public function GetProductsByParametre(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Sales_pos', Sale::class);
        $perPage = 8;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $data = [];

        $product_warehouse_data = product_warehouse::where('warehouse_id', $request->warehouse_id)
            ->with('product', 'product.unitSale')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($request) {
                return $query->whereHas('product', function ($q) use ($request) {
                    $q->where('not_selling', '=', 0);
                })->where(function ($query) use ($request) {
                        if ($request->stock == '1') {
                            return $query;
                        }
                    });
            })

            // Filter
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('category_id'), function ($query) use ($request) {
                    return $query->whereHas('product', function ($q) use ($request) {
                        $q->where('category_id', '=', $request->category_id);
                    });
                });
            })
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('brand_id'), function ($query) use ($request) {
                    return $query->whereHas('product', function ($q) use ($request) {
                        $q->where('brand_id', '=', $request->brand_id);
                    });
                });
            });
        $totalRows = $product_warehouse_data->count();

        $product_warehouse_data = $product_warehouse_data->offset($offSet)->limit(8)->get();


        foreach ($product_warehouse_data as $product_warehouse) {
            $base_price = $product_warehouse['product']->price;
            $currency_id = $product_warehouse['product']->price_currency_id;

            if ($product_warehouse->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $product_warehouse->product_id)
                    ->where('id', $product_warehouse->product_variant_id)
                    ->where('deleted_at', null)
                    ->first();

                // Log::info($productsVariants);

                $item['product_variant_id'] = $product_warehouse->product_variant_id;
                $item['Variant'] = $productsVariants->name;
                $item['price'] = $productsVariants->price;
                $item['cost'] = $productsVariants->cost;
                $item['currency_id'] = $productsVariants->currency_id;
                $item['price_currency_id'] = $productsVariants->price_currency_id;

                $item['code'] = $productsVariants->code;
                $item['barcode'] = $productsVariants->code;

                $item['name'] = $product_warehouse['product']->name . '-' . $productsVariants->name;
                
                // Use the variant price and currency
                $base_price = $productsVariants->price;
                $currency_id = $productsVariants->price_currency_id;

                // Set variant-specific currency
                $item['currency'] = CurrencyService::getStoredCurrency($productsVariants->price_currency_id);

            } else if ($product_warehouse->product_variant_id === null) {
                $item['product_variant_id'] = null;
                $item['Variant'] = null;
                $item['code'] = $product_warehouse['product']->code;
                $item['barcode'] = $product_warehouse['product']->code;
                //  Log::info($product_warehouse['product']);
                $item['name'] = $product_warehouse['product']->name;
                // Set product-specific currency
                $item['currency'] = CurrencyService::getStoredCurrency($product_warehouse['product']->price_currency_id);
            }

            $item['id'] = $product_warehouse->product_id;
         
           
            $firstimage = explode(',', $product_warehouse['product']->image);
            $item['image'] = $firstimage[0];

            // Quantity Sale calculation based on unitSale
            if (is_object($product_warehouse['product']['unitSale']) && isset($product_warehouse['product']['unitSale']->operator)) {

                if ($product_warehouse['product']['unitSale']->operator == '/') {
                    $item['qte_sale'] = $product_warehouse->qte * $product_warehouse['product']['unitSale']->operator_value;
                    $price = $base_price / $product_warehouse['product']['unitSale']->operator_value;
                } else {
                    $item['qte_sale'] = $product_warehouse->qte / $product_warehouse['product']['unitSale']->operator_value;
                    $price = $base_price * $product_warehouse['product']['unitSale']->operator_value;
                }

                $item['unitSale'] = $product_warehouse['product']['unitSale']->ShortName;
                $item['qte'] = $product_warehouse->qte;
            }

            // Tax and Net Price Calculation
            if ($product_warehouse['product']->TaxNet !== 0.0) {
                // Exclusive tax method
                if ($product_warehouse['product']->tax_method == '1') {
                    $tax_price = $price * $product_warehouse['product']->TaxNet / 100;
                    $item['Net_price'] = $price + $tax_price;
                } else {
                    // Inclusive tax method
                    $item['Net_price'] = $price;
                }
            } else {
                $item['Net_price'] = $price;
            }

            $data[] = $item;
        }



        usort($data, function ($a, $b) {
            return $b['id'] <=> $a['id'];
        });


        return response()->json([
            'products' => $data,
            'totalRows' => $totalRows,
        ]);
    }


    public function GetELementPos(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Sales_pos', Sale::class);
        $clients = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
        $clientsWithPreviousDue = $clients->map(function ($client) {

            $sales = Sale::where('people_id', $client->id);

            $grandTotal = $sales->sum('GrandTotal');
            $paidAmount = $sales->sum('paid_amount');

            $previousDue = $grandTotal - $paidAmount;
            return [
                'id' => $client->id,
                'name' => $client->name,
                'previous_due' => $previousDue
            ];
        });
        $settings = Setting::where('deleted_at', '=', null)->first();

        $user_auth = auth()->user();

     
        $defaultClient = People::where('id', Auth::user()->default_customer)->where('deleted_at', '=', null)->exists() ? Auth::user()->default_customer : '';
        $categories = Category::where('deleted_at', '=', null)->get(['id', 'name']);
        $brands = Brand::where('deleted_at', '=', null)->get();
        $system_bill = SystemBill::all();
     
        
        $warehouseData = $this->getWarehousesData();
        $moneyAccounts = $this->getMoneyAccountData();

        return response()->json([
            'brands' => $brands,
            'defaultClient' => $defaultClient,
            'clients' => $clientsWithPreviousDue,
            'is_imei_sat' => $settings->is_imei_sat,
            'warehouses' => $warehouseData['warehouses'],
            'defaultWarehouse' => $warehouseData['defaultWarehouse'],
            'categories' => $categories,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'currency_id' => Currency::where('default_currency', true)->first()->id,
            'moneyAccounts' => $moneyAccounts,
            'is_averageCostVisible' => $user_auth->is_averageCostVisible,
            'is_billProfitVisible' => $user_auth->is_billProfitVisible,
            'is_negative_warehouse' => $settings->is_negative_warehouse,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),

        ]);
    }

}
