<?php

namespace App\Http\Controllers;

use DB;
use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Unit;
use App\Models\People;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Purchase;
use App\Models\Warehouse;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\expiryProduct;
use App\Models\PeopleAccount;
use App\Models\UserWarehouse;
use App\Models\ProductVariant;
use App\Models\PurchaseDetail;
use App\Models\PurchaseReturn;
use App\Models\PeopleStatement;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use App\Models\WarehouseStatement;
use App\Services\StatementService;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\MoneyAccountStatement;
use App\Http\Requests\PurchaseRequest;
use App\Services\UniqIdentifierService;
use App\Http\Resources\PurchaseResource;
use App\Models\sales_purchase_expiryDate;
use App\Http\Resources\PurchaseShowResource;
use App\Models\ProductUniqueNumberOperation;
use App\Services\UserAccountWarehouseService;

class PurchasesController extends BaseController
{

    //------------- Show ALL Purchases ----------\\

    public function index(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Purchase::class);

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $param = [
            0 => 'like',
            1 => 'like',
            2 => '=',
            3 => 'like',
            4 => '=',
            5 => '=',
        ];
        $columns = [
            0 => 'Ref',
            1 => 'statut',
            2 => 'people_id',
            3 => 'payment_statut',
            4 => 'warehouse_id',
            5 => 'date',
        ];

        $Purchases = Purchase::with(['people', 'warehouse', 'shipmentCosts'])
            ->whereNull('deleted_at')
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $Purchases->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Purchases = $Purchases->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        $suppliers = People::whereNull('deleted_at')->filter($request)->get(['id', 'name']);
        $user_auth = auth()->user();

        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);

        return PurchaseResource::collection($Purchases)->additional([
            'totalRows' => $totalRows,
            'suppliers' => $suppliers,
            'warehouses' => $warehouses,
            'moneyAccounts' => $moneyAccounts,
            'baseCurrency' => Currency::where('base_currency', true)->first()->toArray(),
        ]);
    }
    //------ Store new Purchase -------------\\

    // purchase controller store method.
    public function store(PurchaseRequest $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Purchase::class);

        DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
  
            $validated['payment_statut'] = 'unpaid';
            $validated['rate'] = Currency::find($validated['currency_id'])->rate;
            $validated['user_id'] = Auth::id();
            $purchase = Purchase::create($validated);
            $data = $validated['details'];

            $paid_amount = 0;
            $statementCurrency = Currency::findOrFail($purchase->currency_id);

            if (!empty($validated['account'])) {
                $paid_amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['payment']['amount'], $validated['account']['currency_id'], $purchase->currency_id);
            }

            $exchangeAmountInPurchaseCurrency = 0;

            if ($validated['exchangeMoneyAccount_id']) {
                $exchange_moneyAccount = MoneyAccount::find($validated['exchangeMoneyAccount_id']);
                $exchangeAmountInPurchaseCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['exchangeAmount'], $exchange_moneyAccount->currency_id, $purchase->currency_id);
            }

            $amount_to_be_add_in_paid_amount = $paid_amount - $exchangeAmountInPurchaseCurrency;
            $purchase->paid_amount = $amount_to_be_add_in_paid_amount;
            $purchase->save();

            $newAccountPurchase = StatementService::getPeopleAccount($request->people_id, $request->generalCurrencyId);
           
            PeopleStatement::create([
                'user_id' => Auth::id(),
                'record_id' => $purchase->id,
                'warehouse_id' => $purchase->warehouse_id,
                'currency_id' => $purchase->currency_id,
                'people_account_id' => $newAccountPurchase->id,
                'people_id' => $purchase->people_id,
                'type' => 'purchase',
                'date' => $purchase->date,
                'hijri_date' => $purchase->hijri_date,
                'amount' => $purchase->GrandTotal,
                'ref' => $purchase->Ref,
                'description' => $purchase->notes,
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $purchase->rate,
            ]);

            if ($validated['payment']['status'] != 'pending') {

                $peopleStatement = PeopleStatement::create([
                    'user_id' => Auth::id(),
                    'currency_id' => $statementCurrency->id,
                    'people_account_id' => $newAccountPurchase['id'],
                    'money_account_id' => $validated['account']['id'],
                    'people_id' => $purchase->people_id,
                    'record_id' => $purchase->id,
                    'warehouse_id' => $purchase->warehouse_id,
                    'type' => 'purchase_payment',
                    'date' => $purchase->date,
                    'hijri_date' => $purchase->hijri_date,
                    'amount' => $amount_to_be_add_in_paid_amount,
                    'ref' => $purchase->Ref,
                    'description' => $purchase->notes,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $statementCurrency->rate
                ]);

                MoneyAccountStatement::create([
                    'currency_id' => $validated['account']['currency_id'],
                    'money_account_id' => $validated['account']['id'],
                    'record_id' => $purchase->id,
                    'parent_id' => $peopleStatement->id,
                    'people_id' => $peopleStatement->people_id,
                    'type' => 'purchase_payment',
                    'date' => $purchase->date,
                    'hijri_date' => $purchase->hijri_date,
                    'amount' => $validated['payment']['amount'],
                    'ref' => $purchase->Ref,
                    'description' => $purchase->notes,
                    'debit_or_credit' => 'PayMoney',
                    'rate' => $validated['account']['rate'],
                ]);

                if ($validated['exchangeAmount'] > 0) {
                    MoneyAccountStatement::create([
                        'currency_id' => $exchange_moneyAccount->currency_id,
                        'money_account_id' => $exchange_moneyAccount->id,
                        'record_id' => $purchase->id,
                        'parent_id' => $peopleStatement->id,
                        'people_id' => $peopleStatement->people_id,
                        'type' => 'return_amount',
                        'date' => $purchase->date,
                        'hijri_date' => $purchase->hijri_date,
                        'amount' => $validated['exchangeAmount'],
                        'ref' => $purchase->Ref,
                        // 'description' => $request->notes,
                        'debit_or_credit' => 'ReceiveMoney',
                        'rate' => Currency::find($exchange_moneyAccount->currency_id)->rate,
                    ]);
                }

            } 


            foreach ($data as $value) {

                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $purchase->id,
                    'product_id' => $value['product_id'],
                    'warehouse_id' => $purchase->warehouse_id,
                    'unit_id' => $value['purchase_unit_id'],
                    'currency_id' => $value['currency_id'],
                    'type' => 'purchase',
                    'quantity' => $value['quantity'],
                    'value' => $value['Net_cost'],
                    'add_or_sub' => 'add',
                    'date' => $purchase->date,
                    'hijri_date' => $purchase->hijri_date,
                    'ref' => $purchase->Ref,
                ]);


                $unit = Unit::find($value['purchase_unit_id']);

                $rate = Currency::where('id', $value['currency_id'])->value('rate');
                
                $need_to_update_product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);


                $orderDetails = [
                    'purchase_id' => $purchase->id,
                    'warehouse_id' => $purchase->warehouse_id,
                    'discount_symbol' => $value['discountSymbolDetail'],
                    'quantity' => $value['quantity'],
                    'cost' => $value['Net_cost'],
                    'purchase_unit_id' => $value['purchase_unit_id'],
                    'unit_name' => $unit->name,
                    'unit_operator_value' => $unit->operator_value,
                    'unit_operator' => $unit->operator,
                    'TaxNet' => $value['tax_percent'],
                    'tax_method' => $value['tax_method'],
                    'discount' => $value['DiscountNet'],
                    'discount_method' => $value['discount_Method'],
                    'expiry_date' => $value['expiry_date'] ?? null,
                    'batch_no' => $value['batch_no'] ?? null,
                    'product_id' => $value['product_id'],
                    'product_variant_id' => $value['product_variant_id'],
                    'total_cost' => $value['total_cost'],
                    'total' => $value['subtotal'],
                    'rate' => $rate,
                    'created_at' => Carbon::now(),
                    'currency_id' => $value['currency_id'], 
                    'combo_type' => $need_to_update_product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,

                ];
                

                // Check if the product is combo then along the combo product detail you have to insert all the combo detals
                // it's better to have only one function to manage combo products.


                $productUnitId = Product::where('id', $value['product_id'])->value('unit_id');
                $purchaseUnit = Unit::find($value['purchase_unit_id']);



                $cost_to_be_update = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $value['Net_cost'],
                    $value['currency_id'],
                    $need_to_update_product->currency_id
                );

                $need_to_update_product->cost = ($productUnitId !== $value['purchase_unit_id'])
                    ? ($cost_to_be_update * $purchaseUnit->operator_value)
                    : $cost_to_be_update;


                if (isset($value['manufacture_date'])) {
                    $need_to_update_product->manufacture_date = $value['manufacture_date'];
                }
                if (isset($value['expiry_date'])) {
                    $need_to_update_product->expiry_date = $value['expiry_date'];
                }
                if(isset($value['batch_no'])){
                    $need_to_update_product->batch_no = $value['batch_no'];
                }

                if(isset($value['price'])){
                    $need_to_update_product->price = $value['price'];
                }

                if(isset($value['price_currency_id'])){
                    $need_to_update_product->price_currency_id = $value['price_currency_id'];
                }

                $need_to_update_product->save();

                $orderDetails['net_cost_in_base_currency'] = CurrencyService::convertFromOneCurrencyToAnotherCurrency($value['Net_cost'], $value['currency_id'], Currency::where('base_currency', '=', true)->first()->id);

                $purchaseDetail = PurchaseDetail::create($orderDetails);
                $id = $purchaseDetail->id;


                if ($purchase->statut == "received") {
                    ProductService::adjustStock(
                        $value['product_id'],
                        $purchase->warehouse_id,
                        $value['quantity'],
                        'increment',
                        $purchaseUnit,
                        $value['product_variant_id'] ?? null
                    );
                }

                if ($value['is_unique_product_identifier_set'] && count($value['identifiers'])) {
                    UniqIdentifierService::handleItendifierOperation($value['identifiers'], $value['product_id'], $purchase->warehouse_id, $value['product_variant_id'], true, 'purchase', $purchase->id, $id, $purchase->Ref, 'createPurchase');
                }
                if (Product::where(['id' => $value['product_id'], 'is_expire_date' => true])->exists() && isset($value['expiry_date'])) {

                    Product::where('id', $value['product_id'])->update([ 'expiry_date' => $value['expiry_date'],]);
                }
                if (Product::where(['id' => $value['product_id'], 'is_manufacture_date' => true])->exists() && isset($value['manufacture_date'])) {

                    Product::where('id', $value['product_id'])->update([ 'manufacture_date' => $value['manufacture_date'], ]);
                }

                if (Product::where(['id' => $value['product_id'], 'is_batch_no_set' => true])->exists() && isset($value['batch_no'])) {

                    Product::where('id', $value['product_id'])->update([ 'batch_no' => $value['batch_no'], ]);
                }

                $this->calculateAvgCost($value['product_id'],$value['product_variant_id']);

            }
        }, 10);

        return response()->json(['success' => true, 'message' => 'Purchase Created !!']);
    }

    


    //--------- Update Purchase  -------------\\

    public function update(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Purchase::class);

        request()->validate([
            'warehouse_id' => 'required',
            'people_id' => 'required',
        ]);

        DB::transaction(function () use ($request, $id) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Purchase = Purchase::findOrFail($id);

            if (PurchaseReturn::where('purchase_id', $id)->where('deleted_at', '=', null)->exists()) {
                return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
            } else {

                if (!$view_records) {
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_Purchase);
                }

                $old_purchase_details = PurchaseDetail::where('purchase_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
                $new_purchase_details = $request['details'];
                $length = sizeof($new_purchase_details);

                $new_products_id = [];
                foreach ($new_purchase_details as $new_detail) {
                    $new_products_id[] = $new_detail['id'];
                }
                

                $old_products_id = [];
                foreach ($old_purchase_details as $key => $value) {
                    $old_products_id[] = $value->id;

                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');


                    if ($value['purchase_unit_id'] !== null) {
                        $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                    } else {
                        $product_unit_purchase_id = Product::with('unitPurchase')
                            ->where('id', $value['product_id'])
                            ->first();
                        $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                    }

                    if ($value['purchase_unit_id'] !== null) {
                        if ($current_Purchase->statut == "received") {

                            ProductService::adjustStock(
                                $value['product_id'],
                                $current_Purchase->warehouse_id,
                                $value['quantity'],
                                'decrement',
                                $unit,
                                $value['product_variant_id'] ?? null
                            );
                        }

                        // Delete Detail
                        if (!in_array($old_products_id[$key], $new_products_id)) {
                            $PurchaseDetail = PurchaseDetail::findOrFail($value->id);
                            $PurchaseDetail->delete();
                            UniqIdentifierService::deleteOperations('purchase',$id,$value['product_id']);
                        }

                    
                    }
                }

                // Update Data with New request
                foreach ($new_purchase_details as $key => $prod_detail) {

                    WarehouseStatement::where('record_id', $id)->where('type', 'purchase')->forceDelete();
                    WarehouseStatement::create([
                        'user_id' => Auth::id(),
                        'record_id' => $id,
                        'warehouse_id' => $request->warehouse_id,
                        'unit_id' => $prod_detail['purchase_unit_id'],
                        'product_id' => $prod_detail['product_id'],
                        'currency_id' => $prod_detail['currency_id'],
                        'type' => 'purchase',
                        'quantity' => $prod_detail['quantity'],
                        'value' => $prod_detail['Net_cost'],
                        'add_or_sub' => 'add',
                        'date' => $request->date,
                        'hijri_date' => Jalalian::fromDateTime($request->date)->format('Y/m/d'),
                        'ref' => $current_Purchase->Ref,
                    ]);

                    if ($prod_detail['no_unit'] !== 0) {
                        $unit_prod = Unit::where('id', $prod_detail['purchase_unit_id'])->first();

                        if ($request['statut'] == "received") {


                            ProductService::adjustStock(
                                $prod_detail['product_id'],
                                $request->warehouse_id,
                                $prod_detail['quantity'],
                                'increment',
                                $unit_prod,
                                $prod_detail['product_variant_id'] ?? null
                            );
                        }

                        $product = $prod_detail['product_variant_id'] ? ProductVariant::find($prod_detail['product_variant_id']) : Product::find($prod_detail['product_id']);

                        $rate = Currency::where('id', $prod_detail['currency_id'])->value('rate');

                   
                        $unit = Unit::find($prod_detail['purchase_unit_id']);

                        $orderDetails['purchase_id'] = $id;
                        $orderDetails['discount_symbol'] = $prod_detail['discount_symbol'];
                        $orderDetails['warehouse_id'] = $request->warehouse_id;
                        $orderDetails['cost'] = $prod_detail['Net_cost'];
                        $orderDetails['total_cost'] = $prod_detail['total_cost'];
                        $orderDetails['purchase_unit_id'] = $prod_detail['purchase_unit_id'];
                        $orderDetails['unit_name'] = $unit->name;
                        $orderDetails['unit_operator_value'] = $unit->operator_value;
                        $orderDetails['unit_operator'] = $unit->operator;
                        $orderDetails['TaxNet'] = $prod_detail['tax_percent'];
                        $orderDetails['tax_method'] = $prod_detail['tax_method'];
                        $orderDetails['discount'] = $prod_detail['DiscountNet'];
                        $orderDetails['discount_method'] = $prod_detail['discount_Method'];
                        $orderDetails['quantity'] = $prod_detail['quantity'];
                        $orderDetails['product_id'] = $prod_detail['product_id'];
                        $orderDetails['product_variant_id'] = $prod_detail['product_variant_id'];
                        $orderDetails['total'] = $prod_detail['subtotal'];
                        $orderDetails['currency_id'] = $prod_detail['currency_id'];
                        $orderDetails['rate'] = $rate;
                        $orderDetails['net_cost_in_base_currency'] = CurrencyService::convertFromOneCurrencyToAnotherCurrency($prod_detail['Net_cost'], $prod_detail['currency_id'], Currency::where('base_currency', '=', true)->first()->id);
                        $orderDetails['expiry_date'] = $prod_detail['expiry_date'] ?? null;
                        $orderDetails['batch_no'] = $prod_detail['batch_no'] ?? null;
                        $orderDetails['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;

                 

                        if (!in_array($prod_detail['id'], $old_products_id)) {
                            $newPurchaseDetail = PurchaseDetail::Create($orderDetails);
                        } else {
                           
                            $newPurchaseDetail = PurchaseDetail::find($prod_detail['id']);

                            if ($newPurchaseDetail) {
                                $newPurchaseDetail->fill($orderDetails); // Update attributes
                                $newPurchaseDetail->save(); // Save and trigger events
                            }

                        }

                        if ($prod_detail['is_unique_product_identifier_set'] && count($prod_detail['identifiers'])) {
                            UniqIdentifierService::handleItendifierOperation($prod_detail['identifiers'], $prod_detail['product_id'], $request->warehouse_id, $prod_detail['product_variant_id'], true, 'purchase', $id, $newPurchaseDetail->id, $current_Purchase->Ref, 'updatePurchase');
                        }

                        if(isset($prod_detail['Net_cost'])){
                            $product->cost = $prod_detail['Net_cost'];
                        }

                        if(isset($prod_detail['currency_id'])){
                            $product->currency_id = $prod_detail['currency_id'];
                        }   

                        if(isset($prod_detail['expiry_date'])){
                            $product->expiry_date = $prod_detail['expiry_date'];
                        }

                        if(isset($prod_detail['manufacture_date'])){
                            $product->manufacture_date = $prod_detail['manufacture_date'];
                        }

                        if(isset($prod_detail['batch_no'])){
                            $product->batch_no = $prod_detail['batch_no'];
                        }

                        $product->save();
                        $this->calculateAvgCost($prod_detail['product_id'],$prod_detail['product_variant_id']);
                    }

            
                }

                $due = $request['GrandTotal'] - $current_Purchase->paid_amount;
                if ($due === 0.0 || $due < 0.0) {
                    $payment_statut = 'paid';
                } else if ($due != $request['GrandTotal']) {
                    $payment_statut = 'partial';
                } else if ($due == $request['GrandTotal']) {
                    $payment_statut = 'unpaid';
                }

                $current_Purchase->update([
                    'date' => $request['date'],
                    'hijri_date' => Jalalian::fromDateTime($request->date)->format('Y/m/d'),
                    'people_id' => $request['people_id'],
                    'warehouse_id' => $request['warehouse_id'],
                    'notes' => $request['notes'],
                    'tax_rate' => $request['tax_rate'],
                    'TaxNet' => $request['TaxNet'],
                    'discount' => $request['discount'],
                    'discount_symbol' => $request['discount_symbol'],
                    'shipping' => $request['shipping'],
                    'statut' => $request['statut'],
                    'custom_bill_number' => $request['customeBillNumber'],
                    'GrandTotal' => $request['GrandTotal'],
                    'payment_statut' => $payment_statut,
                    'currency_id' => $request->generalCurrencyId,
                    'rate' => Currency::find($request->generalCurrencyId)->rate,
                ]);



                $peopleAccount = StatementService::getPeopleAccount($request->people_id, $request->generalCurrencyId);
                $statement = PeopleStatement::where('type', 'purchase')
                    ->where('record_id', $id)->first();
                $statement->update([
                    'amount' => $request['GrandTotal'],
                    'hijri_date' => Jalalian::fromDateTime($request->date)->format('Y/m/d'),
                    'date' => $request->date,
                    'currency_id' => $request->generalCurrencyId,
                    'people_account_id' => $peopleAccount->id,
                    'warehouse_id' => $request->warehouse_id,
                    'rate' => Currency::find($request->generalCurrencyId)->rate,
                ]);
            }
        }, 10);

        return response()->json(['success' => true, 'message' => 'Purchase Updated !!']);
    }

    //------ Delete Purchase -------------\\

    public function destroy(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Purchase::class);

        \DB::transaction(function () use ($id, $request) {

            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Purchase = Purchase::findOrFail($id);
            $old_purchase_details = PurchaseDetail::where('purchase_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            WarehouseStatement::where('record_id', $id)->where('type', 'purchase')->delete();

            if (PurchaseReturn::where('purchase_id', $id)->where('deleted_at', '=', null)->exists()) {
                return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
            } else {


                if (!$view_records) {
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_Purchase);
                }

                foreach ($old_purchase_details as $key => $value) {

                    $is_unique_product_identifier_set = Product::where('id', $value->product_id)->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                        UniqIdentifierService::deleteOperations('purchase',$id,$value['product_id']);  
                    }
                    if ($value['purchase_unit_id'] !== null) {
                        $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                    } else {
                        $product_unit_purchase_id = Product::with('unitPurchase')
                            ->where('id', $value['product_id'])
                            ->first();
                        $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                    }

                    if ($current_Purchase->statut == "received") {

                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Purchase->warehouse_id,
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );
                    }


                    if (Product::where(['id' => $value['product_id'], 'is_expire_date' => true])->exists()) {

                        ExpiryProduct::where('purchase_details_id', $value['id'])
                            ->when(

                                ExpiryProduct::where('purchase_details_id', $value['id'])->exists(),
                                function ($query) {
                                    $query->delete();
                                }

                            );

                        sales_purchase_expiryDate::where('purchase_detail_id', $value['id'])
                            ->when(

                                sales_purchase_expiryDate::where('purchase_detail_id', $value['id'])->exists(),
                                function ($query) {
                                    $query->delete();
                                }

                            );

                        if ($value['is_expiry_date_set']) {


                            Product::where('id', $value['product_id'])->update(['expiry_date' => null, 'expiry_date_type' => null]);

                            $new_purchase_details = DB::table('purchase_details')
                                ->join('expiry_products', 'expiry_products.purchase_details_id', '=', 'purchase_details.id')
                                ->where('purchase_details.is_expiry_date_set', false)
                                ->where('expiry_products.is_expired', false)
                                ->where('purchase_details.product_id', $value['product_id'])
                                ->select('purchase_details.id as purchase_id')
                                ->first();
                            if ($new_purchase_details) {
                                $updatedId = PurchaseDetail::find($new_purchase_details->purchase_id);
                                if ($updatedId) {
                                    $updatedId->is_expiry_date_set = true;
                                    $updatedId->save();
                                }
                            }
                        }
                    }
                    $value->delete();
                    $this->calculateAvgCost($value['product_id'],$value['product_variant_id']);
                   
                }

                //! handle money account people account
                StatementService::reverseTransactions(
                    $id,
                    ['purchase', 'purchase_payment'],
                    'purchase_payment'
                );


                $current_Purchase->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }
        }, 10);

        return response()->json(['success' => true, 'message' => 'Purchase Deleted !!']);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Purchase::class);

        \DB::transaction(function () use ($request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;

            foreach ($selectedIds as $purchase_id) {


                WarehouseStatement::where('record_id', $purchase_id)->where('type', 'purchase')->delete();

                UniqIdentifierService::destroyIdentifiers($purchase_id, 'purchase', false);

                if (PurchaseReturn::where('purchase_id', $purchase_id)->where('deleted_at', '=', null)->exists()) {
                    return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
                } else {

                    $current_Purchase = Purchase::findOrFail($purchase_id);


                    $old_purchase_details = PurchaseDetail::where('purchase_id', $purchase_id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
                    if (!$view_records) {
                        $this->authorizeForUser($request->user('api'), 'check_record', $current_Purchase);
                    }
                    foreach ($old_purchase_details as $key => $value) {

                        if ($value['purchase_unit_id'] !== null) {
                            $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                        } else {
                            $product_unit_purchase_id = Product::with('unitPurchase')
                                ->where('id', $value['product_id'])
                                ->first();
                            $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                        }

                        if ($current_Purchase->statut == "received") {
                            ProductService::adjustStock(
                                $value['product_id'],
                                $current_Purchase->warehouse_id,
                                $value['quantity'],
                                'decrement',
                                $unit,
                                $value['product_variant_id'] ?? null
                            );
                        }

                        if (Product::where(['id' => $value['product_id'], 'is_expire_date' => true])->exists()) {

                            ExpiryProduct::where('purchase_details_id', $value['id'])
                                ->when(

                                    ExpiryProduct::where('purchase_details_id', $value['id'])->exists(),
                                    function ($query) {
                                        $query->delete();
                                    }

                                );
                            sales_purchase_expiryDate::where('purchase_detail_id', $value['id'])
                                ->when(

                                    sales_purchase_expiryDate::where('purchase_detail_id', $value['id'])->exists(),
                                    function ($query) {
                                        $query->delete();
                                    }

                                );

                            if ($value['is_expiry_date_set']) {


                                Product::where('id', $value['product_id'])->update(['expiry_date' => null, 'expiry_date_type' => null]);

                                $new_purchase_details = DB::table('purchase_details')
                                    ->join('expiry_products', 'expiry_products.purchase_details_id', '=', 'purchase_details.id')
                                    ->where('purchase_details.is_expiry_date_set', false)
                                    ->where('expiry_products.is_expired', false)
                                    ->where('purchase_details.product_id', $value['product_id'])
                                    ->select('purchase_details.id as purchase_id')
                                    ->first();

                                if ($new_purchase_details) {


                                    $updatedId = PurchaseDetail::find($new_purchase_details->purchase_id);
                                    if ($updatedId) {
                                        $updatedId->is_expiry_date_set = true;
                                        $updatedId->save();
                                    }
                                }
                            }
                        }
                        $value->delete();

                        $this->calculateAvgCost($value['product_id'],$value['product_variant_id']);
                        
               
                    }

                    //! handle money account people account
                    StatementService::reverseTransactions(
                        $current_Purchase->id,
                        ['purchase', 'purchase_payment'],
                        'purchase_payment'
                    );

                    $current_Purchase->update([
                        'deleted_at' => Carbon::now(),
                    ]);
                }
            }
        });
    }


    //---------------- Get Details Purchase -----------------\\

    public function show(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'view', Purchase::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $purchase = Purchase::with('details.product.unitPurchase')
            ->whereNull('deleted_at')
            ->findOrFail($id);

        $company = Setting::where('deleted_at', '=', null)->first();

        return PurchaseShowResource::make($purchase)->additional([
            'company' => $company,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames()
        ]);
    }



    //----------------- purchase PDF -----------------\\

    public function Purchase_pdf(Request $request, $id)
    {
        $Purchase_data = Purchase::with('details.product.unitPurchase')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $purchaseResource = new PurchaseShowResource($Purchase_data);
        $purchaseData = $purchaseResource->toArray($request);

        $purchase = $purchaseData['purchase'];

         // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $purchaseData['details'] = $purchaseData['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        $details = $purchaseData['details'];

       

        $settings = Setting::where('deleted_at', '=', null)->first();
        $symbol = Currency::where('id', '=', $Purchase_data->currency_id)->first()->code;

        $Html = view('pdf.purchase_pdf', [
            'symbol' => $symbol,
            'setting' => $settings,
            'purchase' => $purchase,
            'details' => $details,
        ])->render();
        $mpdf = new Mpdf();
        $mpdf->WriteHTML($Html);
        $mpdf->Output('sale.pdf', 'D');
    }

    //---------------- Show Form Create Purchase ---------------\\

    public function create(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Purchase::class);

        $user_auth = auth()->user();

        $suppliers = People::whereNull('deleted_at')->filter($request)->get(['id', 'name']);
        $currency_id = Currency::where('default_currency', '=', true)->first()->id;
        $settings = Setting::first();

        $warehouseData = $this->getWarehousesData();
        $moneyAccounts = $this->getMoneyAccountData();

        $defaultClient = People::where('id', Auth::user()->default_customer)->where('deleted_at', '=', null)->exists() ? Auth::user()->default_customer : '';

        return response()->json([
            'suppliers' => $suppliers,
            'warehouses' => $warehouseData['warehouses'],
            'defaultWarehouse' => $warehouseData['defaultWarehouse'],
            'defaultStakeholder' => $defaultClient,
            'currenices' => Currency::whereNull('deleted_at')->get(),
            'is_manufactureDate_set' => $settings->is_manufactureDate_set,
            'is_expiryDate_set' => $settings->is_expiryDate_set,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'moneyAccounts' => $moneyAccounts,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
            'currency_id' => $currency_id

        ]);
    }

    //-------------Show Form Edit Purchase-----------\\

    public function edit(Request $request, $id)
    {
        if (PurchaseReturn::where('purchase_id', $id)->where('deleted_at', '=', null)->exists()) {
            return response()->json(['success' => false, 'Return exist for the Transaction' => false], 403);
        } else {

            $this->authorizeForUser($request->user('api'), 'update', Purchase::class);
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');

            $Purchase_data = Purchase::with('details.product.unitPurchase')
                ->where('deleted_at', '=', null)
                ->findOrFail($id);

            $details = array();
            // Check If User Has Permission view All Records
            if (!$view_records) {
                // Check If User->id === Purchase->id
                $this->authorizeForUser($request->user('api'), 'check_record', $Purchase_data);
            }

            if ($Purchase_data->people_id) {
                if (People::where('id', $Purchase_data->people_id)->where('deleted_at', '=', null)->first()) {
                    $purchase['people_id'] = $Purchase_data->people_id;
                } else {
                    $purchase['people_id'] = '';
                }
            } else {
                $purchase['people_id'] = '';
            }

            if ($Purchase_data->warehouse_id) {
                if (Warehouse::where('id', $Purchase_data->warehouse_id)->where('deleted_at', '=', null)->first()) {
                    $purchase['warehouse_id'] = $Purchase_data->warehouse_id;
                } else {
                    $purchase['warehouse_id'] = '';
                }
            } else {
                $purchase['warehouse_id'] = '';
            }

            $purchase['date'] = $Purchase_data->date;
            $purchase['tax_rate'] = $Purchase_data->tax_rate;
            $purchase['TaxNet'] = $Purchase_data->TaxNet;
            $purchase['customeBillNumber'] = $Purchase_data->custom_bill_number;
            $purchase['discount'] = $Purchase_data->discount;
            $purchase['shipping'] = $Purchase_data->shipping;
            $purchase['statut'] = $Purchase_data->statut;
            $purchase['currency'] = CurrencyService::getStoredCurrency($Purchase_data->currency_id);
            $purchase['notes'] = $Purchase_data->notes;
            $purchase['discount_symbol'] = $Purchase_data->discount_symbol;
            $purchase['GrandTotal'] = $Purchase_data->GrandTotal;
            $currencies = Currency::all();
            $purchase_currency = $Purchase_data->currency_id;
            $onlyfilteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($purchase_currency) {
                return $currency['id'] == $purchase_currency;
            });

            $purchase['totalCurrencyId'] = key($onlyfilteredCurrency);

            $setting = Setting::first();

            $detail_id = 0;

            // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
            $Purchase_data['details'] = $Purchase_data['details']->filter(function ($detail) {
                return $detail->combo_type !== ComboType::COMBO_SUB;
            });

            foreach ($Purchase_data['details'] as $detail) {



                //-------check if detail has purchase_unit_id Or Null
                if ($detail->purchase_unit_id !== null) {
                    $unit = Unit::where('id', $detail->purchase_unit_id)->first();
                    $data['no_unit'] = 1;
                } else {
                    $product_unit_purchase_id = Product::with('unitPurchase')
                        ->where('id', $detail->product_id)
                        ->first();
                    $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                    $data['no_unit'] = 0;
                }

                $data['currency_id'] = $detail->currency_id;


                if ($detail->product_variant_id) {
                    $item_product = product_warehouse::where('product_id', $detail->product_id)
                        ->where('deleted_at', '=', null)
                        ->where('product_variant_id', $detail->product_variant_id)
                        ->where('warehouse_id', $Purchase_data->warehouse_id)
                        ->first();

                    $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                        ->where('id', $detail->product_variant_id)->first();

                    $item_product ? $data['del'] = 0 : $data['del'] = 1;
                    $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                    $data['product_variant_id'] = $detail->product_variant_id;

                    if ($unit && $unit->operator == '/') {
                        $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                    } else if ($unit && $unit->operator == '*') {
                        $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                    } else {
                        $data['stock'] = 0;
                    }
                } else {
                    $item_product = product_warehouse::where('product_id', $detail->product_id)
                        ->where('deleted_at', '=', null)->where('product_variant_id', '=', null)
                        ->where('warehouse_id', $Purchase_data->warehouse_id)->first();

                    $item_product ? $data['del'] = 0 : $data['del'] = 1;
                    $data['product_variant_id'] = null;
                    $data['code'] = $detail['product']['code'];


                    if ($unit && $unit->operator == '/') {
                        $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                    } else if ($unit && $unit->operator == '*') {
                        $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                    } else {
                        $data['stock'] = 0;
                    }
                }

                $data['id'] = $detail->id;
                $data['discount_symbol'] = $detail->discount_symbol;
                $data['name'] = $detail['product']['name'];
                $expiry_product = ExpiryProduct::where('purchase_details_id', $detail->id)->where('product_id', $detail->product_id)->first();
                $data['is_expire_date'] = $detail['product']['is_expire_date'];
                $data['is_manufacture_date'] = $detail['product']['is_manufacture_date'];

                if ($data['is_expire_date'] && $expiry_product) {

                    $data['check_expiry_date'] = $detail['product']['is_expire_date'];
                    $data['currentLocale'] = $expiry_product->expiry_date_type;
                    $data['expiry_date'] = $expiry_product->expiry_date;
                }

                $data['formattedExpiryDate'] = Carbon::now();

                $data['detail_id'] = $detail_id += 1;
                $data['quantity'] = $detail->quantity;
                $data['product_id'] = $detail->product_id;
                $data['unitPurchase'] = $unit->ShortName;

                $data['expiry_date'] = $detail['product']['expiry_date'];
                $data['manufacture_date'] = $detail['product']['manufacture_date'];
                $data['purchase_unit_id'] = $unit->id;


                $detail_currency = $detail->currency_id;
                $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {

                    return $currency['id'] == $detail_currency;
                });

                $data['currentIndex'] = key($filteredCurrency);
                $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];

                if ($data['is_unique_product_identifier_set']) {
                   
                    $data['identifiers']= UniqIdentifierService::fetchUniqueIdentifiers('purchase',$detail->id);
                }

                if ($detail->discount_method == '2') {
                    $data['DiscountNet'] = $detail->discount;
                } else {
                    $data['DiscountNet'] = $detail->discount;
                }
                $tax_cost = $detail->TaxNet * (($detail->cost - $data['DiscountNet']) / 100);
                $data['Unit_cost'] = $detail->cost;
                $data['total_cost'] = $detail->total_cost;
                $data['tax_percent'] = $detail->TaxNet;
                $data['tax_method'] = $detail->tax_method;
                $data['discount'] = $detail->discount;
                $data['discount_Method'] = $detail->discount_method;
                $data['is_batch_no_set'] = $detail['product']['is_batch_no_set'];

                $data['batch_no'] = $detail->batch_no;
                if ($detail->tax_method == '1') {
                    $data['Net_cost'] = $detail->cost;
                    $data['taxe'] = $tax_cost;
                    $data['subtotal'] = ($data['Net_cost'] * $data['quantity']) + ($tax_cost * $data['quantity']);
                } else {
                    $data['Net_cost'] = $detail->cost;
                    $data['taxe'] = $detail->cost - $data['Net_cost'] - $data['DiscountNet'];
                    $data['subtotal'] = ($data['Net_cost'] * $data['quantity']) + ($tax_cost * $data['quantity']);
                }

                $details[] = $data;
            }
            //get warehouses assigned to user
            $user_auth = auth()->user();
            $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
            $suppliers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);

            return response()->json([
                'details' => $details,
                'purchase' => $purchase,
                'suppliers' => $suppliers,
                'warehouses' => $warehouses,
                'currencies' => $currencies,
                'is_expiryDate_set' => $setting->is_expiryDate_set,
                'is_manufactureDate_set' => $setting->is_manufactureDate_set,
                'is_batch_no_set' => $setting->is_batch_no_set,
                'is_imei_sat' => $setting->is_imei_sat,
                'is_shasi_set' => $setting->is_shasi_set,
                'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
                'is_unique_product_identifier_set' => $setting->is_unique_product_identifier_set,
            ]);
        }
    }


    //------------------- get_Products_by_purchase -----------------\\

    public function get_Products_by_purchase(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'create', PurchaseReturn::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Purchase_data = Purchase::with('details.product.unitPurchase')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $details = array();
        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $Purchase_data);
        }
        $Return_detail['people_id'] = $Purchase_data->people_id;
        $Return_detail['warehouse_id'] = $Purchase_data->warehouse_id;
        $Return_detail['purchase_id'] = $Purchase_data->id;
        $Return_detail['tax_rate'] = 0;
        $Return_detail['TaxNet'] = 0;
        $Return_detail['discount'] = 0;
        $Return_detail['shipping'] = 0;
        $Return_detail['statut'] = "completed";
        $Return_detail['notes'] = "";
        $detail_id = 0;

        $Purchase_data['details'] = $Purchase_data['details']->filter(function ($detail) {
            return $detail->combo_type !== ComboType::COMBO_SUB;
        });


        foreach ($Purchase_data['details'] as $detail) {

            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
                $data['no_unit'] = 1;
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                $data['no_unit'] = 0;
            }
            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('warehouse_id', $Purchase_data->warehouse_id)
                    ->first();
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();
                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                $data['product_variant_id'] = $detail->product_variant_id;
                if ($unit && $unit->operator == '/') {
                    $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $data['stock'] = 0;
                }
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)->where('product_variant_id', '=', null)
                    ->where('warehouse_id', $Purchase_data->warehouse_id)->first();
                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = null;
                $data['code'] = $detail['product']['code'];
                if ($unit && $unit->operator == '/') {
                    $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $data['stock'] = 0;
                }
            }
            $data['id'] = $detail->id;
            $data['discount_symbol'] = $detail->discount_symbol;
            $data['name'] = $detail['product']['name'];
            $data['detail_id'] = $detail_id += 1;
            $data['quantity'] = $detail->quantity;
            $data['purchase_quantity'] = $detail->quantity;
            $data['product_id'] = $detail->product_id;
            $data['unitPurchase'] = $unit->ShortName;
            $data['purchase_unit_id'] = $unit->id;


            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->cost * $detail->discount / 100;
            }

            $tax_cost = $detail->TaxNet * (($detail->cost - $data['DiscountNet']) / 100);
            $data['Unit_cost'] = $detail->cost;
            $data['tax_percent'] = $detail->TaxNet;
            $data['tax_method'] = $detail->tax_method;
            $data['discount'] = $detail->discount;
            $data['discount_Method'] = $detail->discount_method;

            if ($detail->tax_method == '1') {
                $data['Net_cost'] = $detail->cost - $data['DiscountNet'];
                $data['taxe'] = $tax_cost;
                $data['subtotal'] = ($data['Net_cost'] * $data['quantity']) + ($tax_cost * $data['quantity']);
            } else {
                $data['Net_cost'] = ($detail->cost - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->cost - $data['Net_cost'] - $data['DiscountNet'];
                $data['subtotal'] = ($data['Net_cost'] * $data['quantity']) + ($tax_cost * $data['quantity']);
            }

            $details[] = $data;
        }

        return response()->json([
            'details' => $details,
            'purchase_return' => $Return_detail,
        ]);
    }

    private function calculateAvgCost($product_id, $product_variant_id)
    {

        $product = Product::find($product_id);

        // Set the product average cost
        $productAvgCost = ProductService::averageCost($product_id);   
        $product->averageCost = $productAvgCost;

        // Set the product moving average cost
        $product->moving_avg_cost = ProductService::movingAvgCost($product_id);

        // dd($product);

        // Save the product
        $product->save();

        // Set the product variant moving average cost
        if ($product_variant_id) {
            $variant_product = ProductVariant::where('id', $product_variant_id)->first();
            $variant_product->moving_avg_cost = ProductService::movingAvgCostVariant($product_id, $product_variant_id);;
            $variant_product->save();
        }

    }
}