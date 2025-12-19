<?php

namespace App\Http\Controllers;

use DB;
use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Unit;
use App\Models\People;
use App\utils\helpers;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\SaleDetail;
use App\Models\SaleReturn;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\PeopleAccount;
use App\Models\ProductVariant;
use App\Models\PeopleStatement;
use App\Services\DateFormatter;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Models\SaleReturnDetails;
use App\Services\CurrencyService;
use App\Models\WarehouseStatement;
use App\Services\StatementService;
use Illuminate\Support\Facades\Auth;
use App\Models\MoneyAccountStatement;
use App\Services\UniqIdentifierService;
use App\Http\Requests\SaleReturnRequest;
use App\Http\Resources\SaleReturnResource;
use App\Models\ProductUniqueNumberOperation;
use App\Services\UserAccountWarehouseService;

class SalesReturnController extends BaseController
{

    //------------ GET ALL Sale Return--------------\\

    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', SaleReturn::class);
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
            6 => '=',
        );
        $columns = array(
            0 => 'Ref',
            1 => 'statut',
            2 => 'people_id',
            3 => 'payment_statut',
            4 => 'warehouse_id',
            5 => 'date',
            6 => 'sale_id',
        );

        $SaleReturn = SaleReturn::with('sale', 'people', 'warehouse')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $SaleReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $SaleReturn = $SaleReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        $customers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
        $sales = Sale::where('deleted_at', '=', null)->get(['id', 'Ref']);
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);
        return SaleReturnResource::collection($SaleReturn)->additional([
            'totalRows' => $totalRows,
            'customers' => $customers,
            'warehouses' => $warehouses,
            'sales' => $sales,
            'moneyAccounts' => $moneyAccounts
        ]);
    }

    //------------ Store new Sale Return --------------\\

    public function store(SaleReturnRequest $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', SaleReturn::class);

        DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
           
            $validated['payment_statut'] = 'unpaid';
            $validated['rate'] = Currency::find($validated['currency_id'])->rate;
            $validated['user_id'] = Auth::id();
            $saleReturn = SaleReturn::create($validated);

            $paid_amount = 0;
            $statementCurrency = null;
            $statementCurrency = Currency::findOrFail($saleReturn->currency_id);


            if (!empty($validated['account'])) {
                $paid_amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['payment']['amount'], $validated['account']['currency_id'], $saleReturn->currency_id);
            }

            $exchangeAmountInSaleReturnCurrency = 0;

            if ($validated['exchangeMoneyAccount_id']) {
                $exchange_moneyAccount = MoneyAccount::find($validated['exchangeMoneyAccount_id']);
                $exchangeAmountInSaleReturnCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['exchangeAmount'], $exchange_moneyAccount->currency_id, $saleReturn->currency_id);
            }

            $amount_to_be_add_in_paid_amount = $paid_amount - $exchangeAmountInSaleReturnCurrency;
            $saleReturn->paid_amount = $amount_to_be_add_in_paid_amount;
            $saleReturn->save();

            $newAccountSaleReturn = StatementService::getPeopleAccount($request->people_id, $request->SalesCurrency['id']);
            
            
            PeopleStatement::create([
                'user_id' => Auth::id(),
                'currency_id' => $request->SalesCurrency['id'],
                'people_account_id' => $newAccountSaleReturn->id,
                'people_id' => $request->people_id,
                'warehouse_id' => $saleReturn->warehouse_id,
                'record_id' => $saleReturn->id,
                'type' => 'sale_return',
                'date' => $request->date,
                'hijri_date' => $saleReturn->hijri_date,
                'amount' => $request->GrandTotal,
                'ref' => $saleReturn->Ref,
                'description' => $request->notes,
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $saleReturn->rate,
            ]);

            if ($request->payment['status'] != 'pending') {

                $peopleStatement = PeopleStatement::create([
                    'user_id' => Auth::id(),
                    'currency_id' => $statementCurrency->id,
                    'people_account_id' => $newAccountSaleReturn->id,
                    'money_account_id' => $request->account['id'],
                    'people_id' => $request->people_id,
                    'warehouse_id' => $saleReturn->warehouse_id,
                    'record_id' => $saleReturn->id,
                    'hijri_date' => $saleReturn->hijri_date,
                    'type' => 'sale_return_payment',
                    'date' => $request->date,
                    'amount' => $amount_to_be_add_in_paid_amount,
                    'ref' => $saleReturn->Ref,
                    'description' => $request->notes,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $statementCurrency->rate
                ]);


                //!manage moneyaccount
                MoneyAccountStatement::create([
                    'currency_id' => $request->account['currency_id'],
                    'money_account_id' => $request->account['id'],
                    'record_id' => $saleReturn->id,
                    'parent_id' => $peopleStatement->id,
                    'people_id' => $peopleStatement->people_id,
                    'type' => 'sale_return_payment',
                    'date' => $request->date,
                    'amount' => $request->payment['amount'],
                    'hijri_date' => $saleReturn->hijri_date,
                    'ref' => $saleReturn->Ref,
                    'description' => $request->notes,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $request->account['rate'],
                ]);

                if ($request->exchangeAmount > 0) {
                    MoneyAccountStatement::create([
                        'currency_id' => $exchange_moneyAccount->currency_id,
                        'money_account_id' => $exchange_moneyAccount->id,
                        'record_id' => $saleReturn->id,
                        'parent_id' => $peopleStatement->id,
                        'people_id' => $peopleStatement->people_id,
                        'type' => 'return_amount',
                        'date' => $request->date,
                        'hijri_date' => $saleReturn->hijri_date,
                        'amount' => $request->exchangeAmount,
                        'ref' => $saleReturn->Ref,
                        'debit_or_credit' => 'ReceiveMoney',
                        'rate' => Currency::find($exchange_moneyAccount->currency_id)->rate,
                    ]);
                }
            } else {

            }

            $data = $request['details'];

            // dd($data);
            foreach ($data as $key => $value) {

                $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);


                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $saleReturn->id,
                    'product_id' => $value['product_id'],
                    'warehouse_id' => $saleReturn->warehouse_id,
                    'unit_id' => $value['sale_unit_id'],
                    'currency_id' => $value['saleDetailCurrency']['id'],
                    'type' => 'sale_return',
                    'quantity' => $value['quantity'],
                    'value' => $value['Unit_price'],
                    'add_or_sub' => 'add',
                    'date' => $saleReturn->date,
                    'hijri_date' => $saleReturn->hijri_date,
                    'ref' => $saleReturn->Ref,
                ]);
                $unit = Unit::where('id', $value['sale_unit_id'])->first();

                $total_loss = ProductService::calculateLoss(
                    $validated['sale_id'],
                    $value['product_id'],
                    $value['quantity'],
                    $value['product_variant_id']
                );
                // dd($value);
                $orderDetails = [
                    'sale_return_id' => $saleReturn->id,
                    'warehouse_id' => $value['warehouse_id'],
                    'quantity' => $value['quantity'],
                    'price' => $value['Unit_price'],
                    'sale_unit_id' => $value['sale_unit_id'],
                    'unit_name' => $unit->name ?? null,
                    'unit_operator_value' => $unit->operator_value ?? null,
                    'unit_operator' => $unit->operator ?? null,
                    'TaxNet' => $value['tax_percent'],
                    'tax_method' => $value['tax_method'],
                    'discount' => $value['discount'],
                    'discount_method' => $value['discount_Method'],
                    'product_id' => $value['product_id'],
                    'product_variant_id' => $value['product_variant_id'],
                    'total' => $value['subtotal'],
                    'total_loss' => $total_loss,
                    'currency_id' => $value['saleDetailCurrency']['id'],
                    'sale_detail_id' => $value['sale_detail_id'],
                    'created_at' => Carbon::now(),
                    'combo_type' => $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,
                ];


                if ($saleReturn->statut == "received") {
                    ProductService::adjustStock(
                        $value['product_id'],
                        $value['warehouse_id'],
                        $value['quantity'],
                        'increment',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );
                }

                $sale_return_detail_id = SaleReturnDetails::create($orderDetails)->id;

                if (isset($value['is_unique_product_identifier_set'])) {
                    if (isset($value['returnIdentifiers']) && is_array($value['returnIdentifiers'])) {
                        
                        UniqIdentifierService::handleItendifierOperation($value['returnIdentifiers'], 
                        $value['product_id'], $saleReturn->warehouse_id, $value['product_variant_id'], 
                        true, 'saleReturn', $saleReturn->id, $sale_return_detail_id, $saleReturn->Ref, 'Sale Return Create');
                    }
                }
            }
        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ Update Return Sale--------------\\

    public function update(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', SaleReturn::class);

        DB::transaction(function () use ($request, $id) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_SaleReturn = SaleReturn::findOrFail($id);

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $current_SaleReturn);
            }

            $old_return_details = SaleReturnDetails::where('sale_return_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            $new_return_details = $request['details'];
            $length = sizeof($new_return_details);

            $new_products_id = [];
            foreach ($new_return_details as $new_detail) {
                $new_products_id[] = $new_detail['id'];
            }

            // Init Data with old Parametre
            $old_products_id = [];
            foreach ($old_return_details as $key => $value) {

                $old_products_id[] = $value->id;

                $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                if ($is_unique_product_identifier_set) {
                    UniqIdentifierService::deleteOperations('saleReturn',$id,$value['product_id']);
                }

                //check if detail has sale_unit_id Or Null
                if ($value['sale_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['sale_unit_id'])->first();
                } else {
                    $product_unit_sale_id = Product::with('unitSale')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                }
                // dd($value);

                if ($value['sale_unit_id'] !== null) {
                    if ($current_SaleReturn->statut == "received") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $value['warehouse_id'],
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );

                    }

                    // Delete Detail
                    if (!in_array($old_products_id[$key], $new_products_id)) {
                        $SaleReturnDetails = SaleReturnDetails::findOrFail($value->id);
                        $SaleReturnDetails->delete();
                    }
                }
            }

            // Update Data with New request
            foreach ($new_return_details as $key => $product_detail) {
                $product = $product_detail['product_variant_id'] ? ProductVariant::find($product_detail['product_variant_id']) : Product::find($product_detail['product_id']);

                $warehouseStatement = WarehouseStatement::where('record_id', $id)->where('type', 'sale_return')->first();
                $warehouseStatement->update([
                    'quantity' => $product_detail['quantity'],

                ]);
                if ($product_detail['no_unit'] !== 0) {
                    $unit_prod = Unit::where('id', $product_detail['sale_unit_id'])->first();

                    if ($request['statut'] == "received") {
                        ProductService::adjustStock(
                            $product_detail['product_id'],
                            $product_detail['warehouse_id'],
                            $product_detail['quantity'],
                            'increment',
                            $unit_prod,
                            $product_detail['product_variant_id'] ?? null
                        );

                    }

                    $orderDetails['sale_return_id'] = $id;
                    $orderDetails['sale_detail_id'] = $product_detail['sale_detail_id'];
                    $orderDetails['sale_unit_id'] = $product_detail['sale_unit_id'];
                    $orderDetails['unit_name'] = $unit->name ?? null;
                    $orderDetails['unit_operator_value'] = $unit->operator_value ?? null;
                    $orderDetails['unit_operator'] = $unit->operator ?? null;

                    $orderDetails['quantity'] = $product_detail['quantity'];
                    $orderDetails['price'] = $product_detail['Unit_price'];
                    $orderDetails['TaxNet'] = $product_detail['tax_percent'];
                    $orderDetails['tax_method'] = $product_detail['tax_method'];
                    $orderDetails['discount'] = $product_detail['discount'];
                    $orderDetails['discount_method'] = $product_detail['discount_Method'];
                    $orderDetails['product_id'] = $product_detail['product_id'];
                    $orderDetails['product_variant_id'] = $product_detail['product_variant_id'];
                    $orderDetails['total'] = $product_detail['subtotal'];
                    $orderDetails['currency_id'] = $product_detail['saleDetailCurrency']['id'];
                    $orderDetails['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;

                    
                    $total_loss = ProductService::calculateLoss(
                        $current_SaleReturn->sale_id,
                        $product_detail['product_id'],
                        $product_detail['quantity'],
                        $product_detail['product_variant_id']
                    );
                    $orderDetails['total_loss'] = $total_loss;

                    if (!in_array($product_detail['id'], $old_products_id)) {
                        $sale_return_detail = SaleReturnDetails::Create($orderDetails);
                        $sale_return_detail_id = $sale_return_detail->id;
                    } else {
                        
                        $sale_return_detail_id = $product_detail['id'];

                        $detail = SaleReturnDetails::find($product_detail['id']);

                        if ($detail) {
                            $detail->fill($orderDetails); // Update attributes
                            $detail->save(); // Save and trigger events
                        }

                    }
                }

                if (isset($product_detail['is_unique_product_identifier_set'])) {
                    if (isset($product_detail['returnIdentifiers']) && is_array($product_detail['returnIdentifiers'])) {
                    
                        UniqIdentifierService::handleItendifierOperation($product_detail['returnIdentifiers'],
                         $product_detail['product_id'], $request->warehouse_id, $product_detail['product_variant_id'], 
                         true, 'saleReturn', $current_SaleReturn->id, $sale_return_detail_id, $current_SaleReturn->Ref, 'Sale return Update');
                    }
                }
            }

            $due = $request['GrandTotal'] - $current_SaleReturn->paid_amount;
            if ($due === 0.0 || $due < 0.0) {
                $payment_statut = 'paid';
            } else if ($due != $request['GrandTotal']) {
                $payment_statut = 'partial';
            } else if ($due == $request['GrandTotal']) {
                $payment_statut = 'unpaid';
            }

            $current_SaleReturn->update([
                'date' => $request['date'],
                'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                'notes' => $request['notes'],
                'statut' => $request['statut'],
                'tax_rate' => $request['tax_rate'],
                'TaxNet' => $request['TaxNet'],
                'discount' => $request['discount'],
                'discount_symbol' => $request['discount_symbol'],
                'shipping' => $request['shipping'],
                'GrandTotal' => $request['GrandTotal'],
                'payment_statut' => $payment_statut,
                'currency_id' => $request->SalesCurrency['id'],
                'rate' => Currency::find($request->SalesCurrency['id'])->rate,

            ]);

            $statement = PeopleStatement::where('type', 'sale_return')
                ->where('record_id', $id)->first();
            $statement->update([
                'amount' => $request['GrandTotal'],
                'date' => $request['date'],
                'warehouse_id' => $request['warehouse_id'],
                'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                'currency_id' => $request->SalesCurrency['id'],
                'rate' => Currency::find($request->SalesCurrency['id'])->rate,
            ]);


        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ Delete Sale Return--------------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', SaleReturn::class);

        \DB::transaction(function () use ($id, $request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_SaleReturn = SaleReturn::findOrFail($id);
            $old_return_details = SaleReturnDetails::where('sale_return_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            WarehouseStatement::where('record_id', $id)->where('type', 'sale_return')->delete();

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $current_SaleReturn);
            }

            foreach ($old_return_details as $key => $value) {

                $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                if ($is_unique_product_identifier_set) {
                 
                    UniqIdentifierService::deleteOperations('saleReturn',$id,$value['product_id']);  
                }

                if ($value['sale_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['sale_unit_id'])->first();
                } else {
                    $product_unit_sale_id = Product::with('unitSale')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                }

                if ($current_SaleReturn->statut == "received") {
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

            $current_SaleReturn->details()->delete();
            // SaleReturnIme::where('sale_id', $id)->delete();
            StatementService::reverseTransactions(
                $id,
                ['sale_return', 'sale_return_payment'],
                'sale_return_payment'
            );

            $current_SaleReturn->update([
                'deleted_at' => Carbon::now(),
            ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', SaleReturn::class);

        \DB::transaction(function () use ($request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $SaleReturn_id) {
                WarehouseStatement::where('record_id', $SaleReturn_id)->where('type', 'sale_return')->delete();

                $current_SaleReturn = SaleReturn::findOrFail($SaleReturn_id);
                //handle the statements and accounts
                StatementService::reverseTransactions(
                    $current_SaleReturn->id,
                    ['sale_return', 'sale_return_payment'],
                    'sale_return_payment'
                );
                $old_return_details = SaleReturnDetails::where('sale_return_id', $SaleReturn_id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
                if (!$view_records) {
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_SaleReturn);
                }
                foreach ($old_return_details as $key => $value) {


                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                        UniqIdentifierService::deleteOperations('saleReturn',$SaleReturn_id,$value['product_id']);
                    }
                    //check if detail has sale_unit_id Or Null  
                    if ($value['sale_unit_id'] !== null) {
                        $unit = Unit::where('id', $value['sale_unit_id'])->first();
                    } else {
                        $product_unit_sale_id = Product::with('unitSale')
                            ->where('id', $value['product_id'])
                            ->first();
                        $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                    }

                    if ($current_SaleReturn->statut == "received") {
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

                $current_SaleReturn->details()->delete();
                $current_SaleReturn->update([
                    'deleted_at' => Carbon::now(),
                ]);

            }
        }, 10);

        return response()->json(['success' => true]);
    }

    public function create_sell_return(Request $request, $id)
    {


        $this->authorizeForUser($request->user('api'), 'create', SaleReturn::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $SaleReturn = Sale::with('details.product.unitSale')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);

        $details = array();

        // Check If User Has Permission view All Records
        if (!$view_records) {
            // Check If User->id === SaleReturn->id
            $this->authorizeForUser($request->user('api'), 'check_record', $SaleReturn);
        }

        $Return_detail['people_id'] = $SaleReturn->people_id;
        $Return_detail['warehouse_id'] = $SaleReturn->warehouse_id;
        $Return_detail['sale_id'] = $SaleReturn->id;
        $Return_detail['sale_ref'] = $SaleReturn->Ref;
        $Return_detail['tax_rate'] = 0;
        $Return_detail['TaxNet'] = 0;
        $Return_detail['discount'] = 0;
        $Return_detail['shipping'] = 0;
        $Return_detail['statut'] = "received";
        $Return_detail['notes'] = "";


        $Return_detail['SalesCurrency'] = Currency::where('id', $SaleReturn->currency_id)->first(['id', 'code', 'rate']);

        $detail_id = 0;

          // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $SaleReturn['details'] = $SaleReturn['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });


        foreach ($SaleReturn['details'] as $detail) {
            if ($detail->is_service) {
                continue;
            }



            $data['sale_detail_id'] = $detail->id;
            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
                $data['no_unit'] = 1;
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                $data['no_unit'] = 0;
            }

            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('deleted_at', '=', null)
                    ->where('warehouse_id', $SaleReturn->warehouse_id)
                    ->first();

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = $detail->product_variant_id;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('warehouse_id', $SaleReturn->warehouse_id)
                    ->where('deleted_at', '=', null)->where('product_variant_id', '=', null)
                    ->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = null;
                $data['code'] = $detail['product']['code'];
            }

            $data['id'] = $detail->id;
            $data['detail_id'] = $detail_id += 1;
            $data['quantity'] = 0;
            $data['sale_quantity'] = $detail->quantity;
            $data['product_id'] = $detail->product_id;
            $data['name'] = $detail['product']['name'];
            $data['type_product'] = $detail['product']['type_product'];
            $data['unitSale'] = $unit->ShortName;
            $data['sale_unit_id'] = $unit->id;

            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];

            if ($data['is_unique_product_identifier_set']) {
                $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('sale',$detail->id);
            }

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->price * $detail->discount / 100;
            }

            $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
            $data['Unit_price'] = $detail->price;
            $data['tax_percent'] = $detail->TaxNet;
            $data['tax_method'] = $detail->tax_method;
            $data['discount'] = $detail->discount;
            $data['discount_Method'] = $detail->discount_method;
            $data['warehouse_id'] = $detail->warehouse_id;


            if ($detail->tax_method == '1') {

                $data['Net_price'] = $detail->price - $data['DiscountNet'];
                $data['taxe'] = $tax_price;
                $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
            } else {

                $data['Net_price'] = ($detail->price - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
                $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
            }



            $data['saleDetailCurrency'] = Currency::where('id', $detail->currency_id)->first(['id', 'code', 'rate']);


            $details[] = $data;
        }
        $user_auth = auth()->user();

        $moneyAccounts = $this->getMoneyAccountData();
        $setting = Setting::where('deleted_at', '=', null)->first();
        
        return response()->json([

            'details' => $details,
            'sale_return' => $Return_detail,
            'currency_id' => $SaleReturn->currency_id,
            'moneyAccounts' => $moneyAccounts,
            'currencies' => Currency::whereNull('deleted_at')->get(),
            'is_unique_product_identifier_set' => $setting->is_unique_product_identifier_set,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
        ]);
    }


        //------------- Show Form Edit Sale Return-----------\\

    public function edit_sell_return(Request $request, $id, $sale_id)
    {

        $this->authorizeForUser($request->user('api'), 'update', SaleReturn::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $SaleReturn = SaleReturn::with('sale', 'details.product.unitSale')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $details = array();
        // Check If User Has Permission view All Records
        if (!$view_records) {
            // Check If User->id === SaleReturn->id
            $this->authorizeForUser($request->user('api'), 'check_record', $SaleReturn);
        }

        $currencies = Currency::get(['id', 'name', 'code', 'rate']);

        $Return_detail['people_id'] = $SaleReturn->people_id;
        $Return_detail['warehouse_id'] = $SaleReturn->warehouse_id;
        $Return_detail['sale_id'] = $SaleReturn->sale_id ? $SaleReturn['sale']->id : NULL;
        $Return_detail['sale_ref'] = $SaleReturn['sale'] ? $SaleReturn['sale']->Ref : '---';
        $Return_detail['date'] = $SaleReturn->date;
        $Return_detail['tax_rate'] = $SaleReturn->tax_rate;
        $Return_detail['TaxNet'] = $SaleReturn->TaxNet;
        $Return_detail['discount'] = $SaleReturn->discount;
        $Return_detail['GrandTotal'] = $SaleReturn->GrandTotal;
        $Return_detail['discount_symbol'] = $SaleReturn->discount_symbol;
        $Return_detail['shipping'] = $SaleReturn->shipping;
        $Return_detail['notes'] = $SaleReturn->notes;
        // $Return_detail['currency'] = CurrencyService::getStoredCurrency($SaleReturn->currency_id);
        $Return_detail['statut'] = $SaleReturn->statut;
        $Return_detail['SalesCurrency'] = Currency::where('id', $SaleReturn->currency_id)->first(['id', 'code', 'rate']);
        $Sale_currency = $SaleReturn->currency_id;
        $onlyfilteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($Sale_currency) {
            return $currency['id'] == $Sale_currency;
        });
        $Return_detail['totalCurrencyId'] = key($onlyfilteredCurrency);

        $detail_id = 0;

        
        $SaleReturn['details'] = $SaleReturn['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });
        
        foreach ($SaleReturn['details'] as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
                $data['no_unit'] = 1;
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                $data['no_unit'] = 0;
            }

            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('deleted_at', '=', null)
                    ->where('warehouse_id', $SaleReturn->warehouse_id)
                    ->first();

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = $detail->product_variant_id;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('warehouse_id', $SaleReturn->warehouse_id)
                    ->where('deleted_at', '=', null)->where('product_variant_id', '=', null)
                    ->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = null;
                $data['code'] = $detail['product']['code'];
            }

            $data['id'] = $detail->id;
            $data['detail_id'] = $detail_id += 1;

            $sell_detail = SaleDetail::where('sale_id', $sale_id)
                ->where('product_id', $detail->product_id)
                ->where('product_variant_id', $detail->product_variant_id)
                ->where('combo_type', '!=', ComboType::COMBO_SUB)
                ->first();

            $data['sale_quantity'] = $sell_detail->quantity;

            $data['quantity'] = $detail->quantity;
            $data['product_id'] = $detail->product_id;
            $data['name'] = $detail['product']['name'];
            $data['unitSale'] = $unit->ShortName;
            $data['sale_unit_id'] = $unit->id;


            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];


            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->price * $detail->discount / 100;
            }

            $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
            $data['Unit_price'] = $detail->price;
            $data['tax_percent'] = $detail->TaxNet;
            $data['tax_method'] = $detail->tax_method;
            $data['discount'] = $detail->discount;
            $data['discount_Method'] = $detail->discount_method;
            $data['sale_detail_id'] = $detail->sale_detail_id;
            $data['warehouse_id'] = $detail->warehouse_id;

            if ($detail->tax_method == '1') {

                $data['Net_price'] = $detail->price - $data['DiscountNet'];
                $data['taxe'] = $tax_price;
                $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
            } else {
                $data['Net_price'] = ($detail->price - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
                $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
            }

            $data['saleDetailCurrency'] = Currency::where('id', $detail->currency_id)->first(['id', 'code', 'rate']);

            if ($data['is_unique_product_identifier_set']) {

                // dd($detail);
                
                $data['returnIdentifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('saleReturn',$detail->id)->toArray();
                // Fetch unique identifiers for the sale detail
                $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('sale',$detail->sale_detail_id)->toArray();

                $data['identifiers'] =  array_udiff($data['identifiers'],$data['returnIdentifiers'], function ($a, $b) {
                    return strcmp(json_encode($a), json_encode($b));
                });

            }

            $details[] = $data;
        }

        $settings = Setting::first();

        // dd($details);
       


        return response()->json([

            'details' => $details,
            'currencies' => $currencies,
            'sale_return' => $Return_detail,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),

        ]);
    }


    //---------------- Get Details Sale Return  -----------------\\

    public function show(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'view', SaleReturn::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Sale_Return = SaleReturn::with('sale', 'details.product.unitSale')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);

        $details = array();

        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $Sale_Return);
        }
        $formatedDate = DateFormatter::format($Sale_Return->date);

        $return_details['Ref'] = $Sale_Return->Ref;
        $return_details['sale_id'] = $Sale_Return->sale_id ? $Sale_Return['sale']->id : NULL;
        $return_details['sale_ref'] = $Sale_Return['sale'] ? $Sale_Return['sale']->Ref : '---';
        $return_details['date'] = $formatedDate;
        $return_details['note'] = $Sale_Return->notes;
        $return_details['statut'] = $Sale_Return->statut;
        $return_details['discount'] = $Sale_Return->discount;
        $return_details['discount_symbol'] = $Sale_Return->discount_symbol;
        $return_details['shipping'] = $Sale_Return->shipping;
        $return_details['tax_rate'] = $Sale_Return->tax_rate;
        $return_details['TaxNet'] = $Sale_Return->TaxNet;
        $return_details['currency'] = CurrencyService::getStoredCurrency($Sale_Return->currency_id);
        $return_details['client_name'] = $Sale_Return['people']->name;
        $return_details['client_phone'] = $Sale_Return['people']->phone;
        $return_details['client_adr'] = $Sale_Return['people']->address;
        $return_details['client_email'] = $Sale_Return['people']->email;
        // $return_details['client_tax'] = $Sale_Return['client']->tax_number;
        $return_details['warehouse'] = $Sale_Return['warehouse']->name;
        $return_details['GrandTotal'] = number_format($Sale_Return->GrandTotal, 2);
        $return_details['paid_amount'] = number_format($Sale_Return->paid_amount, 2);
        $return_details['payment_status'] = $Sale_Return->payment_statut;

         // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $Sale_Return['details'] = $Sale_Return['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });



        foreach ($Sale_Return['details'] as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $data['code'] = $detail['product']['code'];
            }

            $data['quantity'] = $detail->quantity;
            $data['total'] = $detail->total;
            $data['name'] = $detail['product']['name'];
            $data['price'] = $detail->price;
            $data['unit_sale'] = $unit->ShortName;
            

            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];

            if ($data['is_unique_product_identifier_set']) {
                $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('saleReturn', $detail->id);
            }

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->price * $detail->discount / 100;
            }

            $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
            $data['Unit_price'] = $detail->price;
            $data['discount'] = $detail->discount;

            if ($detail->tax_method == '1') {
                $data['Net_price'] = $detail->price - $data['DiscountNet'];
                $data['taxe'] = $tax_price;
            } else {
                $data['Net_price'] = ($detail->price - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
            }

            $data['currency'] = CurrencyService::getStoredCurrency($detail->currency_id);
            $details[] = $data;
        }

        $company = Setting::where('deleted_at', '=', null)->first();

        return response()->json([
            'details' => $details,
            'sale_Return' => $return_details,
            'company' => $company,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames()
        ]);
    }


    //------------- Sale Return PDF-----------\\


    public function Return_pdf(Request $request, $id)
    {
        // Start timing the method execution

        try {

            $details = array();
            $helpers = new helpers();

            // Log time for the SaleReturn query
            $queryStart = microtime(true);
            $Sale_Return = SaleReturn::with('sale', 'details.product.unitSale')
                ->where('deleted_at', '=', null)
                ->findOrFail($id);
            $formatedDate = DateFormatter::format($Sale_Return->date);

            $peopleAccounts = PeopleAccount::where('people_id', $Sale_Return->people_id)
            ->with('currency')
            ->get();

            
            $balance  = $peopleAccounts->map(function ($account) {
                return $account->currency->code . ' ' . round($account->amount, 2);
            })->filter()->implode('|');

            $return_details = [
                'client_name' => $Sale_Return['people']->name,
                'client_phone' => $Sale_Return['people']->phone,
                'client_adr' => $Sale_Return['people']->address,
                'client_email' => $Sale_Return['people']->email,
                // 'client_tax' => $Sale_Return['client']->tax_number,
                'TaxNet' => number_format($Sale_Return->TaxNet, 2, '.', ''),
                'discount' => number_format($Sale_Return->discount, 2, '.', ''),
                'shipping' => number_format($Sale_Return->shipping, 2, '.', ''),
                'statut' => $Sale_Return->statut,
                'sale_ref' => $Sale_Return['sale'] ? $Sale_Return['sale']->Ref : '---',
                'Ref' => $Sale_Return->Ref,
                'date' => $formatedDate,
                'currency' => CurrencyService::getStoredCurrency($Sale_Return->currency_id),
                'GrandTotal' => number_format($Sale_Return->GrandTotal, 2),
                'payment_status' => $Sale_Return->payment_statut,
                'paid_amount' => $Sale_Return->paid_amount,
                'balance' => $balance,
            ];

            // Process sale return details
            $detail_id = 0;

             // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
            $Sale_Return['details'] = $Sale_Return['details']->filter(function ($detail) {
                return $detail['combo_type'] !== ComboType::COMBO_SUB;
            });


            foreach ($Sale_Return['details'] as $detail) {
                // Determine unit
                $unit = $detail->sale_unit_id !== null
                    ? Unit::find($detail->sale_unit_id)
                    : Product::with('unitSale')->find($detail->product_id)->unitSale;

                // Variant code
                $data['code'] = $detail->product_variant_id
                    ? ProductVariant::where('product_id', $detail->product_id)->where('id', $detail->product_variant_id)->first()->name . '-' . $detail['product']['code']
                    : $detail['product']['code'];

                // Add detail data
                $data['currency'] = CurrencyService::getStoredCurrency($detail->currency_id);
                $data['detail_id'] = ++$detail_id;
                $data['quantity'] = number_format($detail->quantity, 2, '.', '');
                $data['total'] = number_format($detail->total, 2, '.', '');
                $data['name'] = $detail['product']['name'];
                $data['unitSale'] = $unit->ShortName;
                $data['price'] = number_format($detail->price, 2, '.', '');
                $data['DiscountNet'] = $detail->discount_method == '2'
                    ? number_format($detail->discount, 2, '.', '')
                    : number_format($detail->price * $detail->discount / 100, 2, '.', '');

                $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
                $data['Unit_price'] = number_format($detail->price, 2, '.', '');
                $data['discount'] = number_format($detail->discount, 2, '.', '');
                $data['Net_price'] = $detail->tax_method == '1'
                    ? $detail->price - $data['DiscountNet']
                    : ($detail->price - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->tax_method == '1'
                    ? number_format($tax_price, 2, '.', '')
                    : number_format($detail->price - $data['Net_price'] - $data['DiscountNet'], 2, '.', '');

                // dd($detail['product']['is_unique_product_identifier_set']);

                $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];
                if ($data['is_unique_product_identifier_set']) {
                    $data['returnIdentifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('saleReturn',$detail->id)->toArray();
                
                }

                $details[] = $data;
             
            }

           


            // Get settings
            $settings = Setting::where('deleted_at', '=', null)->first();
            $symbol = $helpers->Get_Currency_Code();

            // Render HTML view for PDF
            $Html = view('pdf.Sales_Return_pdf', [
                'symbol' => $symbol,
                'setting' => $settings,
                'return_sale' => $return_details,
                'details' => $details,
            ])->render();


            $mpdf = new Mpdf();
            $mpdf->WriteHTML($Html);

            $mpdf->Output('Sales_Return.pdf', 'D');

        } catch (\Exception $e) {

            dd($e->getMessage());
            return response()->json(['error' => 'Failed to generate PDF'], 500);
        }
    }




}
