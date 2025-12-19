<?php

namespace App\Http\Controllers;

use DB;
use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Unit;
use App\Models\Brand;
use App\Models\People;
use App\utils\helpers;
use App\Enum\ComboType;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Shipment;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\PosSetting;
use App\Models\SaleDetail;
use App\Models\SaleReturn;
use App\Models\SystemBill;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\expiryProduct;
use App\Models\PeopleAccount;
use App\Models\UserWarehouse;
use App\Models\ProductVariant;
use App\Models\PurchaseDetail;
use App\Models\PeopleStatement;
use App\Services\DateFormatter;
use App\Services\ProductService;
use App\Models\CustomBillSetting;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use App\Services\DiscountService;
use App\Http\Requests\SaleRequest;
use App\Models\WarehouseStatement;
use App\Services\StatementService;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\SaleResource;
use Illuminate\Support\Facades\Auth;
use App\Models\MoneyAccountStatement;
use App\Services\UniqIdentifierService;
use App\Http\Resources\SaleShowResource;
use App\Models\ProductUniqueNumberOperation;
use App\Services\UserAccountWarehouseService;


class SalesController extends BaseController
{

    //------------- GET ALL SALES -----------\\

    public function index(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'view', Sale::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $param = array(
            0 => 'like',
            1 => 'like',
            2 => '=',
            3 => 'like',
            4 => '=',
            5 => '=',
            6 => 'like',
        );
        $columns = array(
            0 => 'Ref',
            1 => 'statut',
            2 => 'people_id',
            3 => 'payment_statut',
            4 => 'warehouse_id',
            5 => 'date',
            6 => 'shipping_status',
        );
        $Sales = Sale::with('people', 'warehouse', 'user')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $Sales->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }

        $Sales = $Sales->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();
        $customers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);
        return SaleResource::collection($Sales)->additional([
            'totalRows' => $totalRows,
            'customers' => $customers,
            'warehouses' => $warehouses,
            'moneyAccounts' => $moneyAccounts,
            'baseCurrency' => Currency::where('base_currency', '=', true)->first()->toArray(),
        ]);

    }

    //------------- STORE NEW SALE-----------\\

    public function store(SaleRequest $request)
    {

       
        $this->authorizeForUser($request->user('api'), 'create', Sale::class);

        $saleId = null;


        try {
            DB::transaction(function () use ($request, &$saleId) {
                $validated = $request->validated();
                

                $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
                $validated['payment_statut'] = 'unpaid';
                $validated['rate'] = Currency::find($validated['currency_id'])->rate;
                $validated['user_id'] = Auth::id();
                $validated['discount_method'] = $validated['discount_symbol'] == '%' ? 'percentage' : 'fixed';
                $validated['discount'] = DiscountService::setDiscount($validated['GrandTotal'],$validated['discount'],$validated['discount_method']);

                $sale = Sale::create($validated);
                $saleId = $sale->id;
                $paid_amount = 0;
                $statementCurrency = null;
                $statementCurrency = Currency::findOrFail($sale->currency_id);

                if (!empty($validated['account'])) {
                    $paid_amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['payment']['amount'], $validated['account']['currency_id'], $sale->currency_id);
                }
                $exchangeAmountInSaleCurrency = 0;
                if ($validated['exchangeMoneyAccount_id']) {
                    $exchange_moneyAccount = MoneyAccount::find($validated['exchangeMoneyAccount_id']);
                    $exchangeAmountInSaleCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['exchangeAmount'], $exchange_moneyAccount->currency_id, $sale->currency_id);
                }

                $amount_to_be_add_in_paid_amount = $paid_amount - $exchangeAmountInSaleCurrency;
               
                $sale->paid_amount = $amount_to_be_add_in_paid_amount;
                
                $sale->save();
                $newAccountSale = StatementService::getPeopleAccount($request->people_id, $request->generalCurrencyId);

                PeopleStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $sale->id,
                    'warehouse_id' => $sale->warehouse_id,
                    'currency_id' => $request->generalCurrencyId,
                    'people_account_id' => $newAccountSale->id,
                    'people_id' => $request->people_id,
                    'type' => 'sale',
                    'date' => $request->date,
                    'hijri_date' => $sale->hijri_date,
                    'amount' => $request->GrandTotal,
                    'ref' => $sale->Ref,
                    'description' => $request->notes,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $sale->rate,
                ]);

                if ($request->payment['amount'] > 0) {
                    $peopleStatement = PeopleStatement::create([
                        'user_id' => Auth::id(),
                        'record_id' => $sale->id,
                        'currency_id' => $statementCurrency->id,
                        'people_account_id' => $newAccountSale['id'],
                        'money_account_id' => $request->account['id'],
                        'people_id' => $request->people_id,
                        'warehouse_id' => $sale->warehouse_id,
                        'type' => 'sale_payment',
                        'date' => $request->date,
                        'hijri_date' => $sale->hijri_date,
                        'amount' => $amount_to_be_add_in_paid_amount,
                        'ref' => $sale->Ref,
                        'description' => $request->notes,
                        'debit_or_credit' => 'ReceiveMoney',
                        'rate' => $statementCurrency->rate
                    ]);   

                    MoneyAccountStatement::create([
                        'currency_id' => $request->account['currency_id'],
                        'money_account_id' => $request->account['id'],
                        'record_id' => $sale->id,
                        'parent_id' => $peopleStatement->id,
                        'people_id' => $peopleStatement->people_id,
                        'type' => 'sale_payment',
                        'date' => $request->date,
                        'hijri_date' => $sale->hijri_date,
                        'amount' => $request->payment['amount'],
                        'ref' => $sale->Ref,
                        // 'description' => $request->notes,
                        'debit_or_credit' => 'ReceiveMoney',
                        'rate' => $request->account['rate'],
                    ]);

                    if ($request->exchangeAmount > 0) {
                        MoneyAccountStatement::create([
                            'currency_id' => $exchange_moneyAccount->currency_id,
                            'money_account_id' => $exchange_moneyAccount->id,
                            'record_id' => $sale->id,
                            'parent_id' => $peopleStatement->id,
                            'people_id' => $peopleStatement->people_id,
                            'type' => 'return_amount',
                            'date' => $request->date,
                            'hijri_date' => $sale->hijri_date,
                            'amount' => $request->exchangeAmount,
                            'ref' => $sale->Ref,
                            'debit_or_credit' => 'PayMoney',
                            'rate' => Currency::find($exchange_moneyAccount->currency_id)->rate,
                        ]);
                    }
                }


                $data = $request['details'];

        
                $total_cost = 0;
                foreach ($data as $key => $value) {

                    // Important DO NOT REMOVE THIS BECAUSE IN THE FRONT END IT COMES price currency id in create sale
                    // but in pos it come currency_id 
                    $value['currency_id'] = $value['price_currency_id'];


                    if (isset($value['other_columns']) && is_array($value['other_columns'])) {
                        usort($value['other_columns'], function ($a, $b) {
                            // Ensure both labels are set and are strings
                            $labelA = $a['label'] ?? '';
                            $labelB = $b['label'] ?? '';
                            return strcmp($labelA, $labelB); // Compare strings in a locale-aware manner
                        });
                    }

                    WarehouseStatement::create([
                        'user_id' => Auth::id(),
                        'record_id' => $sale->id,
                        'product_id' => $value['product_id'],
                        'warehouse_id' => $value['warehouse_id'],
                        'unit_id' => $value['sale_unit_id'],
                        'currency_id' => $value['currency_id'],
                        'type' => 'sale',
                        'quantity' => $value['quantity'],
                        'value' => $value['Net_price'],
                        'add_or_sub' => 'sub',
                        'date' => $sale->date,
                        'hijri_date' => $sale->hijri_date,
                        'ref' => $sale->Ref,
                    ]);

                    
                    if ($value['is_unique_product_identifier_set'] == 1 && count($value['identifiers']) == $value['quantity'])
                    {
                        $profitAndTotalCost['total_cost'] = ProductService::lastPurchaseCost($value);
                        $profitAndTotalCost['profit'] = $value['subtotal'] - $profitAndTotalCost['total_cost'];
                    }
                    else {
                        $profitAndTotalCost = ProductService::calculateProfit($value);
                    }


                    if ($value['type_product'] === 'service') {
                        $value['sale_unit_id'] = 1;
                    }


                    $saleDetails = new SaleDetail();
               
                    $saleDetails = $saleDetails->prepareData($sale,$value,$profitAndTotalCost);

                    $saleDetails['total_in_base_currency'] = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                        $value['subtotal'], 
                        $value['currency_id'], 
                        Currency::where('base_currency', '=', true)->first()->id
                    );

                    $order_sales_details_id = SaleDetail::create($saleDetails)->id;


                    if (isset($value['is_unique_product_identifier_set'])) {
                        if (isset($value['identifiers']) && is_array($value['identifiers'])) {
                            UniqIdentifierService::handleItendifierOperation($value['identifiers'], $value['product_id'], $value['warehouse_id'], $value['product_variant_id'], false, 'sale',
                             $sale->id, $order_sales_details_id, $sale->Ref, 'saleCreate');
                        }
                    }
                    if ($value['is_service'] == true) {
                        continue;
                    } else {

                        if ($sale->statut == "completed") {
                            $unit = Unit::where('id', $value['sale_unit_id'])->first();
                            ProductService::adjustStock(
                                $value['product_id'],
                                $value['warehouse_id'],
                                $value['quantity'],
                                'decrement',
                                $unit,
                                $value['product_variant_id'] ?? null
                            );

                        }
                    }
                }
                $saleId = $sale->id;
            }, 10);

            return response()->json(['success' => true, 'id' => $saleId]);
        } catch (\Exception $e) {
            Log::error('Transaction failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
    //------------- UPDATE SALE -----------
    public function update(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Sale::class);

        request()->validate([
            'warehouse_id' => 'required',
            'people_id' => 'required',
        ]);
        \DB::transaction(function () use ($request, $id) {

            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Sale = Sale::findOrFail($id);
            $oldPeopleID = $current_Sale->people_id;

            if (SaleReturn::where('sale_id', $id)->where('deleted_at', '=', null)->exists()) {
                return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
            } else {
                // Check If User Has Permission view All Records
                if (!$view_records) {
                    // Check If User->id === Sale->id
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_Sale);
                }

                $old_sale_details = SaleDetail::where('sale_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
                $new_sale_details = $request['details'];
                $length = sizeof($new_sale_details);

                // Get Ids for new Details
                $new_products_id = [];
                foreach ($new_sale_details as $new_detail) {
                    $new_products_id[] = $new_detail['id'];
                }

                // Init Data with old Parametre
                $old_products_id = [];

                foreach ($old_sale_details as $key => $value) {

                    $old_products_id[] = $value->id;
                    if ($value['sale_unit_id'] !== null) {
                        $old_unit = Unit::where('id', $value['sale_unit_id'])->first();
                    } else {
                        $product_unit_sale_id = Product::with('unitSale')->where('id', $value['product_id']) ->first();
                        $old_unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                    }

                    if ($value['sale_unit_id'] !== null) {
                        if ($current_Sale->statut == "completed") {
                            ProductService::adjustStock(
                                $value['product_id'],
                                $value['warehouse_id'],
                                $value['quantity'],
                                'increment',
                                $old_unit,
                                $value['product_variant_id'] ?? null
                            );
                        }
                        // Delete Detail
                        if (!in_array($old_products_id[$key], $new_products_id)) {
                            $SaleDetail = SaleDetail::findOrFail($value->id);
                            $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                            UniqIdentifierService::deleteOperations('sale',$id,$value['product_id']);
                            $SaleDetail->delete();
                        }
                    }
                }

                $sold_products = [];
                $total_cost = 0;
                foreach ($new_sale_details as $prd => $prod_detail) {

                    // Important DO NOT REMOVE THIS BECAUSE IN THE FRONT END IT COMES price_currency id in create sale
                    // but in pos it come currency_id 
                    $prod_detail['currency_id'] = $prod_detail['price_currency_id'];
                    $warehouse_id = $prod_detail['warehouse_id'];
                    $product = $prod_detail['product_variant_id'] ? ProductVariant::find($prod_detail['product_variant_id']) : Product::find($prod_detail['product_id']);

                    WarehouseStatement::where('record_id', $id)->where('type', 'sale')->forceDelete();

                    WarehouseStatement::create([
                        'user_id' => Auth::id(),
                        'record_id' => $id,
                        'warehouse_id' => $prod_detail['warehouse_id'],
                        'unit_id' => $prod_detail['sale_unit_id'],
                        'product_id' => $prod_detail['product_id'],
                        'currency_id' => $prod_detail['currency_id'],
                        'type' => 'sale',
                        'quantity' => $prod_detail['quantity'],
                        'value' => $prod_detail['Net_price'],
                        'add_or_sub' => 'sub',
                        'date' => $request->date,
                        'hijri_date' => Jalalian::fromDateTime($request->hijri_date)->format('Y/m/d'),
                        'ref' => $current_Sale->Ref,
                    ]);
                    $unit = Unit::where('id', $value['sale_unit_id'])->first();



                    if ($prod_detail['no_unit'] !== 0) {
                        $unit_prod = Unit::where('id', $prod_detail['sale_unit_id'])->first();

                        if ($request['statut'] == "completed") {
                            ProductService::adjustStock(
                                $prod_detail['product_id'],
                                $prod_detail['warehouse_id'],
                                $prod_detail['quantity'],
                                'decrement',
                                $old_unit,
                                $prod_detail['product_variant_id'] ?? null
                            );

                        }

                        $orderDetails['sale_id'] = $id;
                        $orderDetails['date'] = $request['date'];
                        $orderDetails['price'] = $prod_detail['Net_price'];
                        $orderDetails['warehouse_id'] = $prod_detail['warehouse_id'];
                        $orderDetails['discount_symbol'] = $prod_detail['discount_symbol'];
                        $orderDetails['sale_unit_id'] = $prod_detail['sale_unit_id'];
                        $orderDetails['TaxNet'] = $prod_detail['tax_percent'];
                        $orderDetails['tax_method'] = $prod_detail['tax_method'];
                       
                        $orderDetails['discount_method'] = $prod_detail['discount_symbol']==='%' ? 'percentage' : 'fixed';
                        $orderDetails['discount'] = DiscountService::setDiscount($prod_detail['subtotal'],$prod_detail['DiscountNet'],$orderDetails['discount_method']);

                        
                        $orderDetails['quantity'] = $prod_detail['quantity'];
                        $orderDetails['product_id'] = $prod_detail['product_id'];
                        $orderDetails['product_variant_id'] = $prod_detail['product_variant_id'];
                        $orderDetails['total'] = $prod_detail['subtotal'];
                        $orderDetails['currency_id'] = $prod_detail['currency_id'];
                        $orderDetails['is_service'] = $prod_detail['is_service'] ?? null;

                        if (isset($prod_detail['other_columns']) && is_array($prod_detail['other_columns'])) {
                            usort($prod_detail['other_columns'], function ($a, $b) {
                                // Ensure both labels are set and are strings
                                $labelA = $a['label'] ?? '';
                                $labelB = $b['label'] ?? '';

                                return strcmp($labelA, $labelB); // Compare strings in a locale-aware manner
                            });
                        }
                        $orderDetails['others'] = json_encode($prod_detail['other_columns'], JSON_UNESCAPED_UNICODE);

                        // dd($prod_detail['identifiers'],$prod_detail['quantity']);

                        if ($prod_detail['is_unique_product_identifier_set'] == 1 && count($prod_detail['identifiers']) == $prod_detail['quantity'])
                        {
                            $profitAndTotalCost['total_cost'] = ProductService::lastPurchaseCost($prod_detail);
                            $profitAndTotalCost['profit'] = $prod_detail['subtotal'] - $profitAndTotalCost['total_cost'];
                        }
                        else {

                            $profitAndTotalCost = ProductService::calculateProfit($prod_detail);
                        }

                        $orderDetails['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;
                        
                        $orderDetails['total_in_base_currency'] = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                            $prod_detail['subtotal'], 
                            $prod_detail['currency_id'], 
                            Currency::where('base_currency', '=', true)->first()->id
                        );

                        if (!in_array($prod_detail['id'], $old_products_id)) {
                            $orderDetails['date'] = Carbon::now();
                            $orderDetails['warehouse_id'] = $warehouse_id;
                            $orderDetails['total_cost'] = $profitAndTotalCost['total_cost'];
                            $orderDetails['profit'] = $profitAndTotalCost['profit'];
                            $orderDetails['sale_unit_id'] = $unit_prod ? $unit_prod->id : Null;
                         
                            $newSaleDetails = SaleDetail::Create($orderDetails);
                          
                        } else {
                            $orderDetails['total_cost'] = $profitAndTotalCost['total_cost'];
                            $orderDetails['profit'] = $profitAndTotalCost['profit'];
                           
                            $newSaleDetails = SaleDetail::find($prod_detail['id']);

                            if ($newSaleDetails) {
                                $newSaleDetails->fill($orderDetails); // Update attributes
                                $newSaleDetails->save(); // Save and trigger events
                            }
                        }
                    }


                    if (isset($prod_detail['is_unique_product_identifier_set']) && isset($prod_detail['identifiers']) && is_array($prod_detail['identifiers'])) {
                   
                        UniqIdentifierService::handleItendifierOperation($prod_detail['identifiers'],
                         $prod_detail['product_id'], $request->warehouse_id, $prod_detail['product_variant_id'],
                          false, 'sale', $id, $newSaleDetails->id, $current_Sale->Ref, 'saleUpdate');
                           
                    }

                }
                $due = $request['GrandTotal'] - $current_Sale->paid_amount;
                if ($due === 0.0 || $due < 0.0) {
                    $payment_statut = 'paid';
                } else if ($due != $request['GrandTotal']) {
                    $payment_statut = 'partial';
                } else if ($due == $request['GrandTotal']) {
                    $payment_statut = 'unpaid';
                }
                $discount_method = $request['discount_symbol']==='%' ? 'percentage' : 'fixed';
                $actualDiscount = DiscountService::setDiscount($request['GrandTotal'],$request['discount'],$discount_method);

                // Check if the people_id is updated then update the Statement of people.
         

                $current_Sale->update([
                    'date' => $request['date'],
                    'people_id' => $request['people_id'],
                    'warehouse_id' => $request['warehouse_id'],
                    'notes' => $request['notes'],
                    'statut' => $request['statut'],
                    'tax_rate' => $request['tax_rate'],
                    'TaxNet' => $request['TaxNet'],
                    'discount_method' => $discount_method,
                    'discount_symbol' => $request['discount_symbol'],
                    'discount' => $actualDiscount,
                    'shipping' => $request['shipping'],
                    'GrandTotal' => $request['GrandTotal'],
                    'custom_bill_number' => $request['customeBillNumber'],
                    'payment_statut' => $payment_statut,
                    'currency_id' => $request->generalCurrencyId,
                    'rate' => Currency::find($request->generalCurrencyId)->rate,
                ]);



                if ($oldPeopleID != $request['people_id'])
                {
                    // update the payment statement and sale statement

                    $peopleAccount = StatementService::getPeopleAccount($request['people_id'],$request->generalCurrencyId);
                    
                    $saleStatement = PeopleStatement::where('type', 'sale')->where('record_id', $id)->first();
                    $oldPeopleAccountID = $saleStatement->people_account_id;

                    $saleStatement->update([
                        'amount' => $request['GrandTotal'],
                        'date' => $request['date'],
                        'people_id' => $request['people_id'],
                        'people_account_id' => $peopleAccount->id,
                        'warehouse_id' => $request['warehouse_id'],
                        'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                        'currency_id' => $request->generalCurrencyId,
                        'rate' => Currency::find($request->generalCurrencyId)->rate,
                    ]);

                    $salePaymentStatement = PeopleStatement::where('type', 'sale_payment')->where('record_id', $id)->get();

                    foreach($salePaymentStatement as $statement)
                    {
                        $statement->update([
                            'people_id' => $request['people_id'],
                            'people_account_id' => $peopleAccount->id,
                        ]);
                    }

                     // call the update balance trigger for the old people account
                    DB::statement("CALL UpdatePeopleAccountBalance({$oldPeopleAccountID})");

                
                }
                else {
                    $statement = PeopleStatement::where('type', 'sale')->where('record_id', $id)->first();

                    $statement->update([
                        'amount' => $request['GrandTotal'],
                        'date' => $request['date'],
                        'warehouse_id' => $request['warehouse_id'],
                        'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                        'currency_id' => $request->generalCurrencyId,
                        'rate' => Currency::find($request->generalCurrencyId)->rate,
                    ]);
                }


         

            }
        }, 10);

        return response()->json(['success' => true]);
    }

    //------------- Remove SALE BY ID -----------\\

    public function destroy(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Sale::class);

        \DB::transaction(function () use ($id, $request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Sale = Sale::findOrFail($id);
            $old_sale_details = SaleDetail::where('sale_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();

            $shipment_data = Shipment::where('sale_id', $id)->first();
            WarehouseStatement::where('record_id', $id)->where('type', 'sale')->delete();

            if (SaleReturn::where('sale_id', $id)->where('deleted_at', '=', null)->exists()) {
                return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
            } else {
                // Check If User Has Permission view All Records
                if (!$view_records) {
                    // Check If User->id === Sale->id
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_Sale);
                }
                foreach ($old_sale_details as $key => $value) {
                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                        UniqIdentifierService::deleteOperations('sale',$id,$value['product_id']);
                    }
                    //check if detail has sale_unit_id Or Null
                    if ($value['sale_unit_id'] !== null) {
                        $old_unit = Unit::where('id', $value['sale_unit_id'])->first();
                    } else {
                        $product_unit_sale_id = Product::with('unitSale') ->where('id', $value['product_id']) ->first();
                        $old_unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                    }
                    if ($current_Sale->statut == "completed") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $value['warehouse_id'],
                            $value['quantity'],
                            'increment',
                            $old_unit,
                            $value['product_variant_id'] ?? null
                        );

                    }
                }

                if ($shipment_data) {
                    $shipment_data->delete();
                }
                //! handle money account people account
                StatementService::reverseTransactions(
                    $id,
                    ['sale', 'sale_payment'],
                    'sale_payment'
                );

                $current_Sale->details()->delete();
                $current_Sale->update([
                    'deleted_at' => Carbon::now(),
                    'shipping_status' => NULL,
                ]);
            }
        }, 10);
        // Loop through each IMEI and store it in the database


        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Sale::class);

        \DB::transaction(function () use ($request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $sale_id) {
                WarehouseStatement::where('record_id', $sale_id)->where('type', 'sale')->delete();

                if (SaleReturn::where('sale_id', $sale_id)->where('deleted_at', '=', null)->exists()) {
                    return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
                } else {
                    $current_Sale = Sale::findOrFail($sale_id);

                    //!handle statements and accounts
                    StatementService::reverseTransactions(
                        $current_Sale->id,
                        ['sale', 'sale_payment'],
                        'sale_payment'
                    );

                    $old_sale_details = SaleDetail::where('sale_id', $sale_id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
                    $shipment_data = Shipment::where('sale_id', $sale_id)->first();

                    // Check If User Has Permission view All Records
                    if (!$view_records) {
                        // Check If User->id === current_Sale->id
                        $this->authorizeForUser($request->user('api'), 'check_record', $current_Sale);
                    }
                    foreach ($old_sale_details as $key => $value) {

                        $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                        if ($is_unique_product_identifier_set) {
                            UniqIdentifierService::deleteOperations('sale',$sale_id,$value['product_id']);
                        }

                        //check if detail has sale_unit_id Or Null
                        if ($value['sale_unit_id'] !== null) {
                            $old_unit = Unit::where('id', $value['sale_unit_id'])->first();
                        } else {
                            $product_unit_sale_id = Product::with('unitSale')
                                ->where('id', $value['product_id'])
                                ->first();
                            $old_unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                        }

                        if ($current_Sale->statut == "completed") {

                            ProductService::adjustStock(
                                $value['product_id'],
                                $value['warehouse_id'],
                                $value['quantity'],
                                'increment',
                                $old_unit,
                                $value['product_variant_id'] ?? null
                            );
                        }
                    }

                    if ($shipment_data) {
                        $shipment_data->delete();
                    }

                    $current_Sale->details()->delete();
                    $current_Sale->update([
                        'deleted_at' => Carbon::now(),
                        'shipping_status' => NULL,
                    ]);
                }
            }
        }, 10);

        return response()->json(['success' => true]);
    }


    //---------------- Get Details Sale-----------------\\

    public function show(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'view', Sale::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $sale_data = Sale::with('details.product.unitSale')->where('deleted_at', '=', null)->findOrFail($id);

            

        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $sale_data);
        }
        $company = Setting::where('deleted_at', '=', null)->first();

        return SaleShowResource::make($sale_data)->additional([
            'company' => $company,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
        ]);

    }

  
    //-------------- Print Invoice ---------------\\

    public function Print_Invoice_POS(Request $request, $id)
    {

        $helpers = new helpers();
        $details = array();

        $sale = Sale::with('details.product.unitSale', 'user:id,firstname', 'warehouse:id,city')
            ->where('deleted_at', '=', null)->findOrFail($id);

        $item['id'] = $sale->id;
        $item['warehouse_id'] = $sale->warehouse_id;
        $item['Ref'] = $sale->Ref;
        $item['notes'] = $sale->notes;
        $item['date'] = $sale->date;
        $item['time'] = $sale->date_time;
        $item['city'] = $sale->warehouse->city;
        $item['user'] = $sale->user->firstname;
        $item['discount'] = $sale->discount;
        $item['discount_symbol'] = $sale->discount_symbol;
        $item['discount_method'] = $sale->discount_method;
        
        $item['shipping'] = $sale->shipping;
        $item['taxe'] = $sale->TaxNet;
        $item['tax_rate'] = $sale->tax_rate;
        $item['client_name'] = $sale['people']->name;
        $item['client_phone'] = $sale['people']->phone;
        $item['client_address'] = $sale['people']->address;
        $item['client_previous_address'] = $sale['people']->previous_address;
        $item['tazkiraNo'] = $sale['people']->tazkiraNo;
        $item['currency'] = CurrencyService::getStoredCurrency($sale->currency_id);
        $item['GrandTotal'] = $sale->GrandTotal;
        $item['paid_amount'] = round($sale->paid_amount, 2);

        $currentDue = $item['GrandTotal'] - $item['paid_amount'];

        $item['current_client_due'] = 0;
        $item['current_provider_due'] = 0;

        if($currentDue > 0){
            $item['current_client_due'] = $currentDue;
        }
        else if($currentDue < 0){
            $item['current_provider_due'] = -($currentDue);
        }

        // for the current current 
        // total due - current due = previous due

        $currencies = Currency::whereNull('deleted_at')->get();

        $payments = MoneyAccountStatement::where('record_id', $id)->where('type', 'sale_payment')->with('currency')->get();

        $item['payments']  = $payments->map(function ($payment) {
            if ($payment->amount > 0) {
                return $payment->currency->code . ' ' . round($payment->amount, 2);
            }
        })->filter()->implode('|');

        $peopleAccounts = PeopleAccount::where('people_id', $sale->people_id)
            ->with('currency')
            ->get();

            
        $item['total_client_due']  = $peopleAccounts->map(function ($account) {
            if ($account->amount > 0) {
                return $account->currency->code . ' ' . round($account->amount, 2);
            }
        })->filter()->implode('|');

        $item['previous_client_due']  = $peopleAccounts->map(function ($account) use ($currentDue, $sale) {
            if ($account->amount > 0) {
                if(isset($sale['currency_id']) && $account->currency_id == $sale->currency_id){
                    return $account->currency->code . ' ' . round($account->amount - $currentDue , 2);
                }

                return $account->currency->code . ' ' . round($account->amount, 2);
            }
        })->filter()->implode('|');


        $item['total_provider_due'] = $peopleAccounts->map(function ($account) {
            if($account->amount < 0)
            {
                return $account->currency->code . ' ' . -(round($account->amount, 2));
            }
        })->filter()->implode('|');

        $label_other_label = array();

        $arrayOfBrands = [];
        //!added by haroon 

         // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $sale['details'] = $sale['details']->filter(function ($detail) {
            return $detail->combo_type !== ComboType::COMBO_SUB;
        });


        foreach ($sale['details'] as $detail) {

            $data['unit_sale'] = 'NA';

            if ($detail->sale_unit_id !== null) {
                $data['unit_sale'] = Unit::where('id', $detail->sale_unit_id)->first()->ShortName;
            } 


            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                $data['name'] = $detail['product']['name'] . '-' . $productsVariants->name;
            } else {
                $data['code'] = $detail['product']['code'];
                $data['name'] = $detail['product']['name'];
            }

            // Fetch related product details including manufacture_date and generic_name
            $product = Product::where('id', $detail->product_id)->first();

            $data['generic_name'] = $product->generic_name;

            if ($product->is_expire_date) {
                $data['expiry_date'] = $product->expiry_date;
            }
            if ($product->is_manufacture_date) {
                $data['manufacure_date'] = $product->manufacure_date;
            }

            if ($product->is_batch_no_set) {
                $data['batch_no'] = $product->batch_no;
            }
            // New fields
            if ($product->is_manufacture_date) {
                $data['manufacture_date'] = $product->manufacture_date;
            }

            $data['is_expire_date'] = $product->is_expire_date;
            $data['is_manufacture_date'] = $product->is_manufacture_date;
            $data['is_batch_no_set'] = $product->is_batch_no_set;
            $data['is_unique_product_identifier_set'] = $product->is_unique_product_identifier_set;

            $data['identifiers'] = [];
            if ($detail['product']->is_unique_product_identifier_set) {
                $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('sale',$detail->id); 
            }
            

            // Other existing fields
            $data['currency'] = Currency::where('id', $detail->currency_id)->first()->code;
            $data['symbol'] = Currency::where('id', $detail->currency_id)->first()->symbol;
            $data['quantity'] = $detail->quantity;
            $data['discount'] = $detail->discount;
            $data['total'] = $detail->total;
            $data['discount_method'] = $detail->discount_method;
            $data['price'] = $detail->price;
            $data['discount_symbol'] = $detail->discount_symbol;
            $data['discount_net'] = $detail->discount;

          

            $brand = Brand::find($product->brand_id);
            $data['brand_name'] = $brand ? $brand->name : null;

            if (isset($brand)) {
                if (!array_key_exists($brand->brand_id, $arrayOfBrands)) {
                    $arrayOfBrands[$brand->brand_id] = [
                        'brand_id' => $brand->brand_id,
                        'header_image' => $brand->header_image,
                    ];
                }
            }

            $category = Category::find($product->category_id);
            $data['category_name'] = $category ? $category->name : null;

            $others = json_decode($detail->others);
            foreach ($others as $key => $loopItem) {
                $label_other_label[] = $loopItem->label;
            }

            $data['others'] = $others;

            // Handle currency and add to details array
            $detail_currency = $detail->currency_id;
            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {
                return $currency['id'] == $detail_currency;
            });


            $data['currentIndex'] = key($filteredCurrency);

            // Add this product's details to the details array
            $details[] = $data;
        }


        $system_bill = SystemBill::where('warehouse_id', $sale->warehouse_id)->first();
        $settings = Setting::where('deleted_at', '=', null)->first();
        $pos_settings = PosSetting::where('deleted_at', '=', null)->first();
        $custom_bill_settings = CustomBillSetting::where('warehouse_id', $sale->warehouse_id)->whereNull('deleted_at')->first();
        $symbol = $helpers->Get_Currency_Code();
        $warehouse = Warehouse::where('id', $sale->warehouse_id)->first();
        $label_other_label = array_unique($label_other_label);

        $item['calculated_discount'] = $this->getDiscount($item);
   

        if ($request->is_pdf) {
            $html = view('pdf.PersianBill', [
                'invoice_pos' => ['sale' => $item, 'details' => $details],
                'custom_bill_settings' => $custom_bill_settings,
                'miladi_date' => $item['date'],
                'hijri_date' => DateFormatter::format($item['date']),
                'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
                'label_other_label' => $label_other_label,
                'headerImageURL' =>  $system_bill->header_image ? '/images/headers/' . $system_bill->header_image : null,
                'currencies' => $currencies,
                'footerImageURL' => $system_bill->footer_image ? '/images/footers/' . $system_bill->footer_image : null,
                'pos_settings' => $pos_settings,
                'warehouse' => $warehouse,
            ])->render();
            try {
                
                $mpdf = new \Mpdf\Mpdf();
                $mpdf->WriteHTML($html);
            } catch (\Mpdf\MpdfException $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            $fileName = 'invoice_' . $item['Ref'] . '.pdf';
            $filePath = public_path('invoices/' . $fileName);

            if (!file_exists(public_path('invoices'))) {
                mkdir(public_path('invoices'), 0777, true);
            }

            $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

            // Store the file path in the database
            $invoice = new Invoice();
            $invoice->file_path = 'invoices/' . $fileName;
            $invoice->bill_type = $system_bill->bill_type;
            $invoice->sale_id = $item['id'];
            $invoice->save();

            return response()->json(['message' => 'invoice send successfully']);
        }

        // If total client due and total provider due is 0 then make the current due as 0
        if($item['total_client_due'] == "" && $item['total_provider_due'] == ""){
            $item['current_client_due'] = 0;
            $item['current_provider_due'] = 0;
        }
        
        // dd($item);

        return response()->json([
            'symbol' => $symbol,
            'payments' => $payments,
            'warehouse' => $warehouse,
            'setting' => $settings,
            'pos_settings' => $pos_settings,
            'custom_bill_settings' => $custom_bill_settings,
            'sale' => $item,
            'details' => $details,
            'label_other_label' => $label_other_label,
            'systemBill' => $system_bill,
            'saleAmountsTotal' => "1",
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
            'arrayOfBrands' => $arrayOfBrands,
            'currencies' => $currencies,
        ]);
    }

    public function getDiscount($sale)
    {
        if($sale['discount'] == 0){
            return $sale['discount'] . " " . $sale['currency'];
        }

        if($sale['discount_method'] == 'percentage')
        {
            $percentageDiscount = " (" . (($sale['discount'] / ($sale['GrandTotal'] + $sale['discount'])) * 100) . "%)";
            return $sale['discount'] . " " . $sale['currency'] . $percentageDiscount;
        }
        return $sale['discount'] . " " . $sale['currency'];
    }

    //------------- SALE PDF -----------\\

    public function Sale_PDF(Request $request, $id)
    {

        $sale_data = Sale::with('details.product.unitSale')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $saleResource = new SaleShowResource($sale_data);
        $saleData = $saleResource->toArray($request);

      
        // dd($saleData['details']);
        $saleData['details'] = $saleData['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        $details = $saleData['details'];


        $settings = Setting::where('deleted_at', '=', null)->first();
        $symbol = Currency::where('id', '=', $sale_data->currency_id)->first()->code;

        $Html = view('pdf.sale_pdf', [
            'symbol' => $symbol,
            'setting' => $settings,
            'sale' => $sale_data,
            'details' => $details,
        ])->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($Html);
        $mpdf->Output('sale.pdf', 'D');
    }

    //----------------Show Form Create Sale ---------------\\

    public function create(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Sale::class);
        
        $clients = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
        $settings = Setting::where('deleted_at', '=', null)->first();
        $defaultClient = People::where('id', Auth::user()->default_customer)->where('deleted_at', '=', null)->exists() ? Auth::user()->default_customer : '';
        $system_bill = SystemBill::all();

        $warehouseData = $this->getWarehousesData();
        $moneyAccounts = $this->getMoneyAccountData();


        return response()->json([
            'currencies' => Currency::whereNull('deleted_at')->get(),
            'clients' => $clients,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'is_negative_warehouse' => $settings->is_negative_warehouse,
            'defaultClient' => $defaultClient,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'is_averageCostVisible' => auth()->user()->is_averageCostVisible,
            'is_billProfitVisible' => auth()->user()->is_billProfitVisible,
            'warehouses' => $warehouseData['warehouses'],
            'defaultWarehouse' => $warehouseData['defaultWarehouse'],
            'currency_id' => Currency::where('default_currency', true)->first()->id,
            'moneyAccounts' => $moneyAccounts,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),

        ]);
    }
    //------------- Show Form Edit Sale -----------\\

    public function edit(Request $request, $id)
    {
        if (SaleReturn::where('sale_id', $id)->where('deleted_at', '=', null)->exists()) {
            return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
        } else {
            $this->authorizeForUser($request->user('api'), 'update', Sale::class);
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $Sale_data = Sale::with('details.product.unitSale')->where('deleted_at', '=', null)->findOrFail($id);
            $details = array();
            // Check If User Has Permission view All Records
            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $Sale_data);
            }

            $sale['people_id'] = People::where('id', $Sale_data->people_id)->where('deleted_at', '=', null)->exists() ? $Sale_data->people_id : '';

            $sale['warehouse_id'] = Warehouse::where('id', $Sale_data->warehouse_id)->where('deleted_at', '=', null)->exists() ? $Sale_data->warehouse_id : '';

            

            $sale['date'] = $Sale_data->date;
            $sale['tax_rate'] = $Sale_data->tax_rate;
            $sale['TaxNet'] = $Sale_data->TaxNet;
            $sale['discount'] = DiscountService::getDiscount($Sale_data->GrandTotal,$Sale_data->discount,$Sale_data->discount_method);
            $sale['discount_symbol'] = $Sale_data->discount_symbol;
            $sale['customeBillNumber'] = $Sale_data->custom_bill_number;
            $sale['shipping'] = $Sale_data->shipping;
            $sale['GrandTotal'] = $Sale_data->GrandTotal;
            $sale['currency'] = CurrencyService::getStoredCurrency($Sale_data->currency_id);

            $sale['statut'] = $Sale_data->statut;
            $sale['notes'] = $Sale_data->notes;

            $currencies = Currency::all();
            $Sale_currency = $Sale_data->currency_id;
            $onlyfilteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($Sale_currency) {
                return $currency['id'] == $Sale_currency;
            });
            $sale['totalCurrencyId'] = key($onlyfilteredCurrency);
            $detail_id = 0;

            $Sale_data['details'] = $Sale_data['details']->filter(function ($detail) {
                return $detail->combo_type !== ComboType::COMBO_SUB;
            });

            foreach ($Sale_data['details'] as $detail) {
                if ($detail->is_service) {
                    $data['is_service'] = true;
                    $data['id'] = $detail->id;
                    $data['name'] = $detail->name;
                } else {
                    $data['is_service'] = false;
                    $data['id'] = $detail->product_id;
                    $data['name'] = $detail->product->name;
                }
                //check if detail has sale_unit_id Or Null
                if ($detail->sale_unit_id !== null) {
                    $unit = Unit::where('id', $detail->sale_unit_id)->first();
                    $data['no_unit'] = 1;
                } else {
                    $product_unit_sale_id = Product::with('unitSale')->where('id', $detail->product_id)->first();
                    $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                    $data['no_unit'] = 0;
                }

                
                if ($detail->product_variant_id) {
                    $item_product = product_warehouse::where('product_id', $detail->product_id)
                        ->where('deleted_at', '=', null)
                        ->where('product_variant_id', $detail->product_variant_id)
                        ->where('warehouse_id', $detail->warehouse_id)
                        ->first();

                    $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                        ->where('id', $detail->product_variant_id)->first();

                    $item_product ? $data['del'] = 0 : $data['del'] = 1;
                    $data['product_variant_id'] = $detail->product_variant_id;
                    $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];

                    if ($unit && $unit->operator == '/') {
                        $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                        $data['fix_stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                    } else if ($unit && $unit->operator == '*') {
                        $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                        $data['fix_stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                    } else {
                        $data['stock'] = 0;
                        $data['fix_stock'] = 0;
                    }
                } else {
                    $item_product = product_warehouse::where('product_id', $detail->product_id)
                        ->where('deleted_at', '=', null)->where('warehouse_id', $detail->warehouse_id)
                        ->where('product_variant_id', '=', null)->first();

                    $item_product ? $data['del'] = 0 : $data['del'] = 1;
                    $data['product_variant_id'] = null;
                    $data['code'] = $detail['product']['code'];

                    if ($unit && $unit->operator == '/') {
                        $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                        $data['fix_stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                    } else if ($unit && $unit->operator == '*') {
                        $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                        $data['fix_stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                    } else {
                        $data['stock'] = 0;
                        $data['fix_stock'] = 0;
                    }
                }

                $data['id'] = $detail->id;
                $data['discount_symbol'] = $detail->discount_method === 'percentage' ? '%' : Currency::where('id', $detail->currency_id)->first()->code;
                $data['detail_id'] = $detail_id += 1;
                $data['product_id'] = $detail->product_id;
                $data['warehouse_id'] = $detail->warehouse_id;
                $data['total'] = $detail->total;
                $data['name'] = $detail['product']['name'];
                $data['type_product'] = $detail['product']['type_product'];
                $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];
                $data['quantity'] = $detail->quantity;
                $data['qte_copy'] = $detail->quantity;
                $data['unit_operator_value'] = $detail->unit_operator_value;
                $data['etat'] = 'current';
                $data['unitSale'] = $unit->ShortName;
                $data['sale_unit_id'] = $unit->id;
                $detail_currency = $detail->currency_id;
                $detail_currency_price = $detail->currency_id;
              
                $data['price_currency_id'] = $detail->currency_id;

                $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {
                    return $currency['id'] == $detail_currency;
                });

                $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($detail_currency_price) {
                    return $currency['id'] == $detail_currency_price;
                });
                $data['currentIndex'] = key($filteredCurrency);
                $data['currentIndexPrice'] = key($filteredCurrencyPrice);
                $data['fixed_currency_index'] = key($filteredCurrencyPrice);


                if ($data['is_unique_product_identifier_set']) {
                    $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('sale',$detail->id);
                }

                $data['DiscountNet'] = DiscountService::getDiscount($detail->total,$detail->discount,$detail->discount_method) / $detail->quantity;

                $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
                $data['Unit_price'] = $detail->price;
                $data['fix_price'] = $detail['product']['price'];
                $data['tax_percent'] = $detail->TaxNet;
                $data['tax_method'] = $detail->tax_method;
                $data['discount'] = $detail->discount;
                $data['discount_Method'] = $detail->discount_method;
                $others = json_decode($detail->others);
                $data['other_columns'] = $others;

                if ($detail->tax_method == '1') {
                    $data['Net_price'] = $detail->price;
                    $data['taxe'] = $tax_price;
                    $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
                } else {
                    $data['Net_price'] = $detail->price;
                    $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
                    $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
                }

                $selected_unit_id = Product::where('id', $detail->product_id)->first()->unit_id;

                $selectedUnits = Unit::where('id', '=', $selected_unit_id)->orWhere('base_unit', '=', $selected_unit_id)->get();
                $relatedUnits = [];

                foreach ($selectedUnits as $unit) {
                    $selectedUnitdata = [
                        'id' => $unit->id,
                        'unit_name' => $unit->name,
                        'base_unit' => $unit->base_unit,
                        'operator' => $unit->operator,
                        'operator_value' => $unit->operator_value,
                    ];

                    $relatedUnits[] = $selectedUnitdata;
                }

                $data['currentUnits'] = json_decode(json_encode($relatedUnits));

                $details[] = $data;
            }

            //get warehouses assigned to user
            $user_auth = auth()->user();
            $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
            $clients = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
            $settings = Setting::first();


            return response()->json([
                'details' => $details,
                'sale' => $sale,
                'clients' => $clients,
                'warehouses' => $warehouses,
                'currencies' => $currencies,
                'is_negative_warehouse' => $settings->is_negative_warehouse,
                'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
                'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
            ]);
        }
    }

}
