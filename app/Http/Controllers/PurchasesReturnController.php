<?php

namespace App\Http\Controllers;

use DB;
use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Unit;
use App\Models\People;
use App\utils\helpers;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Purchase;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\PeopleAccount;
use App\Models\ProductVariant;
use App\Models\PurchaseDetail;
use App\Models\PurchaseReturn;
use App\Models\PeopleStatement;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use App\Models\WarehouseStatement;
use App\Services\StatementService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\MoneyAccountStatement;
use App\Models\PurchaseReturnDetails;
use App\Services\UniqIdentifierService;
use App\Http\Requests\PurchaseReturnRequest;
use App\Models\ProductUniqueNumberOperation;
use App\Services\UserAccountWarehouseService;
use App\Http\Resources\PurchaseReturnResource;

class PurchasesReturnController extends BaseController
{

    //------------ GET ALL Purchases Return  --------------\\

    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', PurchaseReturn::class);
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
            6 => 'purchase_id',
        );
        $data = array();

        $PurchaseReturn = PurchaseReturn::with('purchase', 'people', 'warehouse')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $PurchaseReturn->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $PurchaseReturn = $PurchaseReturn->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();
        $suppliers = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
        $purchases = Purchase::where('deleted_at', '=', null)->get(['id', 'Ref']);
        $user_auth = auth()->user();

        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);
        return PurchaseReturnResource::collection($PurchaseReturn)->additional([
            'totalRows' => $totalRows,
            'suppliers' => $suppliers,
            'warehouses' => $warehouses,
            'purchases' => $purchases,
            'moneyAccounts' => $moneyAccounts

        ]);
    }

    //------------ Store New Purchase Return  --------------\\

    public function store(PurchaseReturnRequest $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', PurchaseReturn::class);

        DB::transaction(function () use ($request) {

            $validated = $request->validated();
            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
         
            $validated['payment_statut'] = 'unpaid';
            $validated['rate'] = Currency::find($validated['currency_id'])->rate;
            $validated['user_id'] = Auth::id();
            $order = PurchaseReturn::create($validated);

            $paid_amount = 0;
            $statementCurrency = null;
                $statementCurrency = Currency::findOrFail($order->currency_id);
            

            if (!empty($validated['account'])) {
                $paid_amount = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['payment']['amount'], $validated['account']['currency_id'], $order->currency_id);
            }

            $exchangeAmountInPurchaseReturnCurrency = 0;

            if ($validated['exchangeMoneyAccount_id']) {
                $exchange_moneyAccount = MoneyAccount::find($validated['exchangeMoneyAccount_id']);
                $exchangeAmountInPurchaseReturnCurrency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($validated['exchangeAmount'], $exchange_moneyAccount->currency_id, $order->currency_id);
            }

            $amount_to_be_add_in_paid_amount = $paid_amount - $exchangeAmountInPurchaseReturnCurrency;
            $order->paid_amount = $amount_to_be_add_in_paid_amount;
            $order->save();

           
            $newAccountPurchaseReturn = StatementService::getPeopleAccount($request->people_id, $request->PurchasesCurrency['id']);

            PeopleStatement::create([
                'user_id' => Auth::id(),
                'currency_id' => $request->PurchasesCurrency['id'],
                'people_account_id' => $newAccountPurchaseReturn->id,
                'people_id' => $request->people_id,
                'warehouse_id' => $order->warehouse_id,
                'record_id' => $order->id,
                'type' => 'purchase_return',
                'date' => $request->date,
                'hijri_date' => $order->hijri_date,
                'amount' => $request->GrandTotal,
                'ref' => $order->Ref,
                'description' => $request->notes,
                'debit_or_credit' => 'PayMoney',
                'rate' => $order->rate,
            ]);


            if ($request->payment['status'] != 'pending') {

                $peopleStatement = PeopleStatement::create([
                    'user_id' => Auth::id(),
                    'currency_id' => $statementCurrency->id,
                    'people_account_id' => $newAccountPurchaseReturn->id,
                    'money_account_id' => $request->account['id'],
                    'people_id' => $request->people_id,
                    'warehouse_id' => $order->warehouse_id,
                    'record_id' => $order->id,
                    'type' => 'purchase_return_payment',
                    'date' => $request->date,
                    'hijri_date' => $order->hijri_date,
                    'amount' => $amount_to_be_add_in_paid_amount,
                    'ref' => $order->Ref,
                    'description' => $request->notes,
                    'debit_or_credit' => 'ReceiveMoney',
                    'rate' => $statementCurrency->rate
                ]);
                
                
                 MoneyAccountStatement::create([
                    'currency_id' => $request->account['currency_id'],
                    'money_account_id' => $request->account['id'],
                    'record_id' => $order->id,
                    'parent_id' => $peopleStatement->id,
                    'people_id' => $peopleStatement->people_id,
                    'type' => 'purchase_return_payment',
                    'date' => $request->date,
                    'hijri_date' => $order->hijri_date,
                    'amount' => $request->payment['amount'],
                    'ref' => $order->Ref,
                    'description' => $request->notes,
                    'debit_or_credit' => 'ReceiveMoney',
                    'rate' => $request->account['rate'],
                ]);

                if ($request->exchangeAmount > 0) {
                    MoneyAccountStatement::create([
                        'currency_id' => $exchange_moneyAccount->currency_id,
                        'money_account_id' => $exchange_moneyAccount->id,
                        'record_id' => $order->id,
                        'parent_id' => $peopleStatement->id,
                        'people_id' => $peopleStatement->people_id,
                        'type' => 'return_amount',
                        'date' => $request->date,
                        'hijri_date' => $order->hijri_date,
                        'amount' => $request->exchangeAmount,
                        'ref' => $order->Ref,
                        // 'description' => $request->notes,
                        'debit_or_credit' => 'PayMoney',
                        'rate' => Currency::find($exchange_moneyAccount->currency_id)->rate,
                    ]);
                }
            }

            $data = $request['details'];
            foreach ($data as $value) {

                 $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);


                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $order->id,
                    'product_id' => $value['product_id'],
                    'warehouse_id' => $order->warehouse_id,
                    'unit_id' => $value['purchase_unit_id'],
                    'currency_id' => $value['purchaseDetailCurrency']['id'],
                    'type' => 'purchase_return',
                    'quantity' => $value['quantity'],
                    'value' => $value['Unit_cost'],
                    'add_or_sub' => 'sub',
                    'date' => $order->date,
                    'hijri_date' => $order->hijri_date,
                    'ref' => $order->Ref,
                ]);

                $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                $orderDetails = [
                    'purchase_return_id' => $order->id,
                    'currency_id' => $value['currency_id'],
                    'warehouse_id' => $order->warehouse_id,
                    'quantity' => $value['quantity'],
                    'cost' => $value['Unit_cost'],
                    'purchase_unit_id' => $value['purchase_unit_id'],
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
                    'purchase_detail_id' => $value['id'],
                    'combo_type' => $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,
                ];



                if ($order->statut == "completed") {
                    ProductService::adjustStock(
                        $value['product_id'],
                        $order->warehouse_id,
                        $value['quantity'],
                        'decrement',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );

                }

                // dd($orderDetails);
                $purchaseReturnDetailId = PurchaseReturnDetails::create($orderDetails);
                $purchaseReturnDetailId = $purchaseReturnDetailId->id;
                // dd($purchaseReturnDetailId);

                if (isset($value['is_unique_product_identifier_set'])) {

                    if (isset($value['returnIdentifiers']) && is_array($value['returnIdentifiers'])) {

                        UniqIdentifierService::handleItendifierOperation($value['returnIdentifiers'], $value['product_id'],$order->warehouse_id, $value['product_variant_id'], false, 'purchaseReturn',
                         $order->id, $purchaseReturnDetailId, $order->Ref, 'purchaseReturnCreate');
                    }
                }



            }
        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ Update Purchase Return --------------\\

    public function update(Request $request, $id)
    {

        
        $this->authorizeForUser($request->user('api'), 'update', PurchaseReturn::class);

        \DB::transaction(function () use ($request, $id) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_PurchaseReturn = PurchaseReturn::findOrFail($id);

            // Check If User Has Permission view All Records
            if (!$view_records) {
                // Check If User->id === PurchaseReturn->id
                $this->authorizeForUser($request->user('api'), 'check_record', $current_PurchaseReturn);
            }

            $old_Return_Details = PurchaseReturnDetails::where('purchase_return_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            $New_Return_Details = $request['details'];
            $length = sizeof($New_Return_Details);

            // Get Ids details
            $new_products_id = [];
            foreach ($New_Return_Details as $new_detail) {
                $new_products_id[] = $new_detail['id'];
            }

            $old_products_id = [];
            foreach ($old_Return_Details as $key => $value) {

              

                $old_products_id[] = $value->id;
                if ($value['purchase_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                } else {
                    $product_unit_purchase_id = Product::with('unitPurchase')->where('id', $value['product_id'])->first();
                    $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                }

                if ($value['purchase_unit_id'] !== null) {
                    if ($current_PurchaseReturn->statut == "completed") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_PurchaseReturn->warehouse_id,
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );

                    }

                    // Delete Detail
                    if (!in_array($old_products_id[$key], $new_products_id)) {
                        $PurchaseReturnDetails = PurchaseReturnDetails::findOrFail($value->id);
                        UniqIdentifierService::deleteOperations('purchaseReturn',$id,$value['product_id']);
                        $PurchaseReturnDetails->delete();
                    }
                }
            }

            // Update Data with New request
            foreach ($New_Return_Details as $key => $product_detail) {

                $product = $product_detail['product_variant_id'] ? ProductVariant::find($product_detail['product_variant_id']) : Product::find($product_detail['product_id']);


                $warehouseStatement = WarehouseStatement::where('record_id', $id)->where('type', 'purchase_return')->first();
                $warehouseStatement->update([ 'quantity' => $product_detail['quantity'], ]);


                if ($product_detail['no_unit'] !== 0) {
                    $unit_prod = Unit::where('id', $product_detail['purchase_unit_id'])->first();

                    if ($current_PurchaseReturn->statut == "completed") {
                       
                        ProductService::adjustStock(
                            $product_detail['product_id'],
                            $request->warehouse_id,
                            $product_detail['quantity'],
                            'decrement',
                            $unit_prod,
                            $product_detail['product_variant_id'] ?? null
                        );

                    }

                    $orderDetails['purchase_return_id'] = $id;
                    $orderDetails['cost'] = $product_detail['Unit_cost'];
                    $orderDetails['purchase_unit_id'] = $product_detail['purchase_unit_id'];
                    $orderDetails['unit_name'] = $unit->name ?? null;
                    $orderDetails['unit_operator_value'] = $unit->operator_value ?? null;
                    $orderDetails['unit_operator'] = $unit->operator ?? null;
                    $orderDetails['TaxNet'] = $product_detail['tax_percent'];
                    $orderDetails['tax_method'] = $product_detail['tax_method'];
                    $orderDetails['discount'] = $product_detail['discount'];
                    $orderDetails['discount_method'] = $product_detail['discount_Method'];
                    $orderDetails['quantity'] = $product_detail['quantity'];
                    $orderDetails['product_id'] = $product_detail['product_id'];
                    $orderDetails['product_variant_id'] = $product_detail['product_variant_id'];
                    $orderDetails['total'] = $product_detail['subtotal'];
                    $orderDetails['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;



                    if (!in_array($product_detail['id'], $old_products_id)) {
                        $purchase_detail = PurchaseReturnDetails::Create($orderDetails);
                        $purchase_return_detail_id = $purchase_detail->id;
                    } else {
                        // PurchaseReturnDetails::where('id', $product_detail['id'])->update($orderDetails);
                        $purchase_return_detail_id = $product_detail['id'];

                        $purchaseReturnDetail = PurchaseReturnDetails::find($product_detail['id']);

                        if ($purchaseReturnDetail) {
                            $purchaseReturnDetail->fill($orderDetails); // Update attributes
                            $purchaseReturnDetail->save(); // Save and trigger events
                        }
                    }
                }


                if (isset($product_detail['is_unique_product_identifier_set'])) {
                    if (isset($product_detail['returnIdentifiers']) && is_array($product_detail['returnIdentifiers'])) {
                        UniqIdentifierService::handleItendifierOperation($product_detail['returnIdentifiers'], 
                        $product_detail['product_id'], $request->warehouse_id, $product_detail['product_variant_id'], 
                        false, 'purchaseReturn', $current_PurchaseReturn->id, $purchase_return_detail_id,  $current_PurchaseReturn->Ref, 'Purchase Return Update');
                    }
                }


            }

            $due = $request['GrandTotal'] - $current_PurchaseReturn->paid_amount;
            if ($due === 0.0 || $due < 0.0) {
                $payment_statut = 'paid';
            } else if ($due != $request['GrandTotal']) {
                $payment_statut = 'partial';
            } else if ($due == $request['GrandTotal']) {
                $payment_statut = 'unpaid';
            }

            $current_PurchaseReturn->update([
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
            ]);

            $statement = PeopleStatement::where('type', 'purchase_return')
                ->where('record_id', $id)->first();
            $statement->update([
                'amount' => $request['GrandTotal'],
                'date' => $request['date'],
                'warehouse_id' => $request['warehouse_id'],
                'hijri_date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
            ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ Delete Purchase Return  --------------\\

    public function destroy(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'delete', PurchaseReturn::class);

        \DB::transaction(function () use ($id, $request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_PurchaseReturn = PurchaseReturn::findOrFail($id);
            $old_Return_Details = PurchaseReturnDetails::where('purchase_return_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();

            WarehouseStatement::where('record_id', $id)->where('type', 'purchase_return')->delete();


            // Check If User Has Permission view All Records
            if (!$view_records) {
                // Check If User->id === PurchaseReturn->id
                $this->authorizeForUser($request->user('api'), 'check_record', $current_PurchaseReturn);
            }

            foreach ($old_Return_Details as $key => $value) {

                $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                if ($is_unique_product_identifier_set) {
                    UniqIdentifierService::deleteOperations('purchaseReturn',$id,$value['product_id']);
                }

                //check if detail has purchase_unit_id Or Null
                if ($value['purchase_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                } else {
                    $product_unit_purchase_id = Product::with('unitPurchase')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                }

                if ($current_PurchaseReturn->statut == "completed") {
                   
                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_PurchaseReturn->warehouse_id,
                        $value['quantity'],
                        'increment',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );
                }

            }
            
            $current_PurchaseReturn->details()->delete();

            StatementService::reverseTransactions(
                $current_PurchaseReturn->id,
                ['purchase_return', 'purchase_return_payment'],
                'purchase_return_payment'
            );
            $current_PurchaseReturn->update([ 'deleted_at' => Carbon::now(),  ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        // dd($request->all());

        $this->authorizeForUser($request->user('api'), 'delete', PurchaseReturn::class);

        \DB::transaction(function () use ($request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;

            foreach ($selectedIds as $PurchaseReturn_id) {
                $current_PurchaseReturn = PurchaseReturn::findOrFail($PurchaseReturn_id);
                StatementService::reverseTransactions(
                    $current_PurchaseReturn->id,
                    ['purchase_return', 'purchase_return_payment'],
                    'purchase_return_payment'
                );

                $old_Return_Details = PurchaseReturnDetails::where('purchase_return_id', $PurchaseReturn_id)
                ->where('combo_type','!=',ComboType::COMBO_SUB)->get();
                WarehouseStatement::where('record_id', $PurchaseReturn_id)->where('type', 'purchase_return')->delete();

                if (!$view_records) {
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_PurchaseReturn);
                }
                foreach ($old_Return_Details as $key => $value) {

                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                        UniqIdentifierService::deleteOperations('purchaseReturn',$PurchaseReturn_id,$value['product_id']);  
                    }

                    //check if detail has purchase_unit_id Or Null
                    if ($value['purchase_unit_id'] !== null) {
                        $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                    } else {
                        $product_unit_purchase_id = Product::with('unitPurchase')
                            ->where('id', $value['product_id'])
                            ->first();
                        $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                    }

                    if ($current_PurchaseReturn->statut == "completed") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_PurchaseReturn->warehouse_id,
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );
                    }
                }
                $current_PurchaseReturn->details()->delete();

                $current_PurchaseReturn->update([ 'deleted_at' => Carbon::now(), ]);

            }
        }, 10);

        return response()->json(['success' => true]);
    }


    //------------------- create_purchase_return -----------------\\

    public function create_purchase_return(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'create', PurchaseReturn::class);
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

        $Return_detail['people_id'] = $Purchase_data->people_id;
        $Return_detail['warehouse_id'] = $Purchase_data->warehouse_id;
        $Return_detail['purchase_id'] = $Purchase_data->id;
        // $currencies = Currency::all();
        $Return_detail['purchase_ref'] = $Purchase_data->Ref;
        $Return_detail['tax_rate'] = 0;
        $Return_detail['TaxNet'] = 0;
        $Return_detail['discount'] = 0;
        $Return_detail['shipping'] = 0;

        $Return_detail['PurchasesCurrency'] = Currency::where('id', $Purchase_data->currency_id)->first(['id', 'code', 'rate']);

        $Return_detail['statut'] = "completed";
        $Return_detail['notes'] = "";

        $detail_id = 0;


         // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $Purchase_data['details'] = $Purchase_data['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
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
            $data['name'] = $detail['product']['name'];
            $data['detail_id'] = $detail_id += 1;
            $data['quantity'] = 0;
            $data['purchase_quantity'] = $detail->quantity;
            $data['product_id'] = $detail->product_id;
            $data['unitPurchase'] = $unit->ShortName;
            $data['purchase_unit_id'] = $unit->id;


            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];
            if ($data['is_unique_product_identifier_set']) {
                $data['identifiers']= UniqIdentifierService::fetchUniqueIdentifiers('purchase',$detail->id);
            }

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
            // $data['currency'] = CurrencyService::getStoredCurrency($detail->currency_id);
            $data['currency_id'] = $detail->currency_id;

            if ($detail->tax_method == '1') {
                $data['Net_cost'] = $detail->cost - $data['DiscountNet'];
                $data['taxe'] = $tax_cost;
                $data['subtotal'] = ($data['Net_cost'] * $data['quantity']) + ($tax_cost * $data['quantity']);
            } else {

                $data['Net_cost'] = ($detail->cost - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->cost - $data['Net_cost'] - $data['DiscountNet'];
                $data['subtotal'] = ($data['Net_cost'] * $data['quantity']) + ($tax_cost * $data['quantity']);
            }

            $data['purchaseDetailCurrency'] = Currency::where('id', $detail->currency_id)->first(['id', 'code', 'rate']);

            $details[] = $data;
        }
        $user_auth = auth()->user();

       

        $settings = Setting::first();
        $moneyAccounts = $this->getMoneyAccountData();
        $unique_product_identifiers = UniqIdentifierService::uniqueNumberNames();


        return response()->json([
            'details' => $details,
            'purchase_return' => $Return_detail,
            'currenices' => Currency::whereNull('deleted_at')->get(),
            'currency_id' => Currency::where('default_currency', true)->first()->id,
            'moneyAccounts' => $moneyAccounts,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'unique_product_identifiers' => $unique_product_identifiers,

        ]);

    }

    //------------- Show Form Edit Purchase Return-----------\\

    public function edit_purchase_return(Request $request, $id, $purchase_id)
    {

        $this->authorizeForUser($request->user('api'), 'update', PurchaseReturn::class);

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Purchase_Return = PurchaseReturn::with('details.product.unitPurchase')
            ->where('deleted_at', '=', null) ->findOrFail($id);
        $details = array();
        // Check If User Has Permission view All Records
        if (!$view_records) {
            // Check If User->id === PurchaseReturn->id
            $this->authorizeForUser($request->user('api'), 'check_record', $Purchase_Return);
        }

        $Return_detail['people_id'] = $Purchase_Return->people_id;
        $Return_detail['warehouse_id'] = $Purchase_Return->warehouse_id;
        $Return_detail['purchase_id'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->id : NULL;
        $Return_detail['purchase_ref'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->Ref : '---';

        $Return_detail['date'] = $Purchase_Return->date;
        $Return_detail['tax_rate'] = $Purchase_Return->tax_rate;
        $Return_detail['TaxNet'] = $Purchase_Return->TaxNet;
        $Return_detail['discount'] = $Purchase_Return->discount;
        $Return_detail['discount_symbol'] = $Purchase_Return->discount_symbol;
        $Return_detail['GrandTotal'] = $Purchase_Return->discoun_symbolt;
        $Return_detail['shipping'] = $Purchase_Return->shipping;
        $Return_detail['notes'] = $Purchase_Return->notes;
        $Return_detail['statut'] = $Purchase_Return->statut;

        $currencies = Currency::all();
        $Return_detail['currency'] = CurrencyService::getStoredCurrency($Purchase_Return->currency_id);

        $purchase_return_currency = $Purchase_Return->currency_id;
        $onlyfilteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($purchase_return_currency) {
            return $currency['id'] == $purchase_return_currency;
        });
        $Return_detail['totalCurrencyId'] = key($onlyfilteredCurrency);
        $Return_detail['PurchasesCurrency'] = Currency::where('id', $Purchase_Return->currency_id)->first(['id', 'code', 'rate']);

        $detail_id = 0;

        // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $Purchase_Return['details'] = $Purchase_Return['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Purchase_Return['details'] as $detail) {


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

            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('warehouse_id', $Purchase_Return->warehouse_id)
                    ->first();

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                $data['product_variant_id'] = $detail->product_variant_id;

                if ($unit && $unit->operator == '/') {
                    $data['current_stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $data['current_stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $data['current_stock'] = 0;
                }
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('warehouse_id', $Purchase_Return->warehouse_id)
                    ->where('deleted_at', '=', null)->where('product_variant_id', '=', null)
                    ->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['code'] = $detail['product']['code'];
                $data['product_variant_id'] = null;

                if ($unit && $unit->operator == '/') {
                    $data['current_stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $data['current_stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $data['current_stock'] = 0;
                }
            }

            $purchase_detail = PurchaseDetail::where('purchase_id', $purchase_id)
                ->where('product_id', $detail->product_id)
                ->where('product_variant_id', $detail->product_variant_id)
                ->where('combo_type', '!=', ComboType::COMBO_SUB)
                ->first();

            $data['purchase_quantity'] = $purchase_detail->quantity;
            $data['stock'] = $data['current_stock'] + $detail->quantity;
            $data['quantity'] = $detail->quantity;
            $data['quantity_copy'] = $detail->quantity;

            $data['name'] = $detail['product']['name'];

            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];

            $data['id'] = $detail->id;
            $data['detail_id'] = $detail_id += 1;
            $data['product_id'] = $detail->product_id;
            $data['unitPurchase'] = $unit->ShortName;
            $data['purchase_unit_id'] = $unit->id;
            $data['purchase_detail_id'] = $detail->purchase_detail_id;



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


            $data['purchaseDetailCurrency'] = Currency::where('id', $detail->currency_id)->first(['id', 'code', 'rate']);


            if ($data['is_unique_product_identifier_set']) {
                $data['returnIdentifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('purchaseReturn',$detail->id)->toArray();
                $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('purchase',$detail->purchase_detail_id)->toArray();

                $data['identifiers'] =  array_udiff($data['identifiers'],$data['returnIdentifiers'], function ($a, $b) {
                    return strcmp(json_encode($a), json_encode($b));
                });
            }

            
            $details[] = $data;
        }
        
        $settings = Setting::first();

        return response()->json([
            'details' => $details,
            'purchase_return' => $Return_detail,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
            'currencies' => $currencies

        ]);
    }




    //---------------- Get Details Purchase Return  -----------------\\

    public function show(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'view', PurchaseReturn::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Purchase_Return = PurchaseReturn::with('purchase', 'details.product.unitPurchase')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);

        $details = array();

        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $Purchase_Return);
        }

        $return_details['purchase_ref'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->Ref : '---';
        $return_details['purchase_id'] = $Purchase_Return['purchase'] ? $Purchase_Return['purchase']->id : NULL;
        $return_details['Ref'] = $Purchase_Return->Ref;
        $return_details['date'] = $Purchase_Return->date;
        $return_details['statut'] = $Purchase_Return->statut;
        $return_details['note'] = $Purchase_Return->notes;
        $return_details['discount'] = $Purchase_Return->discount;
        $return_details['GrandTotal'] = $Purchase_Return->GrandTotal;
        $return_details['shipping'] = $Purchase_Return->shipping;
        $return_details['currency'] = CurrencyService::getStoredCurrency($Purchase_Return->currency_id);

        $return_details['tax_rate'] = $Purchase_Return->tax_rate;
        $return_details['TaxNet'] = $Purchase_Return->TaxNet;
        $return_details['supplier_name'] = $Purchase_Return['people'] ? $Purchase_Return['people']->name : null;
        $return_details['supplier_email'] = $Purchase_Return['people'] ? $Purchase_Return['people']->email : null;
        $return_details['supplier_phone'] = $Purchase_Return['people'] ? $Purchase_Return['people']->phone : null;
        $return_details['supplier_adr'] = $Purchase_Return['people'] ? $Purchase_Return['people']->address : null;
        $return_details['warehouse'] = $Purchase_Return['warehouse']->name;
        $return_details['GrandTotal'] = number_format($Purchase_Return->GrandTotal, 2);
        $return_details['paid_amount'] = number_format($Purchase_Return->paid_amount, 2);
        $return_details['due'] = number_format($Purchase_Return['GrandTotal'] - $Purchase_Return['paid_amount'], 2);
        $return_details['payment_status'] = $Purchase_Return->payment_statut;

        // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $Purchase_Return['details'] = $Purchase_Return['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Purchase_Return['details'] as $detail) {

            //-------check if detail has purchase_unit_id Or Null
            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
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
            $data['cost'] = $detail->cost;
            $data['unit_purchase'] = $unit->ShortName;
            $data['currency'] = CurrencyService::getStoredCurrency($detail->currency_id);
            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];


            if ($data['is_unique_product_identifier_set']) {
                $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('purchaseReturn', $detail->id);
            }

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->cost * $detail->discount / 100;
            }
            $tax_cost = $detail->TaxNet * (($detail->cost - $data['DiscountNet']) / 100);
            $data['Unit_cost'] = $detail->cost;
            $data['discount'] = $detail->discount;
            if ($detail->tax_method == '1') {
                $data['Net_cost'] = $detail->cost - $data['DiscountNet'];
                $data['taxe'] = $tax_cost;
            } else {
                $data['Net_cost'] = ($detail->cost - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->cost - $data['Net_cost'] - $data['DiscountNet'];
            }


            $details[] = $data;
        }

        $company = Setting::where('deleted_at', '=', null)->first();

        return response()->json([
            'details' => $details,
            'purchase_return' => $return_details,
            'company' => $company,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames()
        ]);
    }

    //------------- Purchase Return PDF-----------\\


    public function Return_pdf(Request $request, $id)
    {
        // try {

            $details = array();
            $helpers = new helpers();

            $PurchaseReturn = PurchaseReturn::with('purchase', 'details.product.unitPurchase')
                ->where('deleted_at', '=', null)
                ->findOrFail($id);

            $return_details = [
                'purchase_ref' => $PurchaseReturn['purchase'] ? $PurchaseReturn['purchase']->Ref : '---',
                'supplier_name' => $PurchaseReturn['people']->name,
                'supplier_phone' => $PurchaseReturn['people']->phone,
                'supplier_adr' => $PurchaseReturn['people']->address,
                'supplier_email' => $PurchaseReturn['people']->email,
          
                'TaxNet' => number_format($PurchaseReturn->TaxNet, 2, '.', ''),
                'discount' => number_format($PurchaseReturn->discount, 2, '.', ''),
                'shipping' => number_format($PurchaseReturn->shipping, 2, '.', ''),
                'statut' => $PurchaseReturn->statut,
                'Ref' => $PurchaseReturn->Ref,
                'date' => $PurchaseReturn->date,
                'currency' => CurrencyService::getStoredCurrency($PurchaseReturn->currency_id),
                'GrandTotal' => number_format($PurchaseReturn->GrandTotal, 2, '.', ''),
                'paid_amount' => number_format($PurchaseReturn->paid_amount, 2, '.', ''),
                'due' => number_format($PurchaseReturn['GrandTotal'] - $PurchaseReturn['paid_amount'], 2, '.', ''),
                'payment_status' => $PurchaseReturn->payment_statut,
            ];

            // Process purchase return details
            $detail_id = 0;

            // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
            $PurchaseReturn['details'] = $PurchaseReturn['details']->filter(function ($detail) {
                return $detail['combo_type'] !== ComboType::COMBO_SUB;
            });

            
            foreach ($PurchaseReturn['details'] as $detail) {

                // Determine unit
                $unit = $detail->purchase_unit_id !== null
                    ? Unit::find($detail->purchase_unit_id)
                    : Product::with('unitPurchase')->find($detail->product_id)->unitPurchase;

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
                $data['cost'] = number_format($detail->cost, 2, '.', '');
                $data['unit_purchase'] = $unit->ShortName;
                $data['DiscountNet'] = $detail->discount_method == '2'
                    ? number_format($detail->discount, 2, '.', '')
                    : number_format($detail->cost * $detail->discount / 100, 2, '.', '');

                $tax_cost = $detail->TaxNet * (($detail->cost - $data['DiscountNet']) / 100);
                $data['Unit_cost'] = number_format($detail->cost, 2, '.', '');
                $data['discount'] = number_format($detail->discount, 2, '.', '');
                $data['Net_cost'] = $detail->tax_method == '1'
                    ? $detail->cost - $data['DiscountNet']
                    : ($detail->cost - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = $detail->tax_method == '1'
                    ? number_format($tax_cost, 2, '.', '')
                    : number_format($detail->cost - $data['Net_cost'] - $data['DiscountNet'], 2, '.', '');

                // dd($detail);

                $is_unique_product_identifier_set = $detail['product']['is_unique_product_identifier_set'];
      
                if ($is_unique_product_identifier_set) {
                    $data['identifiers'] = UniqIdentifierService::fetchUniqueIdentifiers('purchaseReturn',$detail->id);
                }



                $details[] = $data;
            }


            // Get settings
            $settings = Setting::where('deleted_at', '=', null)->first();
            $symbol = $helpers->Get_Currency_Code();

            // Render HTML view for PDF
            $Html = view('pdf.Purchase_Return_pdf', [
                'symbol' => $symbol,
                'setting' => $settings,
                'return_purchase' => $return_details,
                'details' => $details,
            ])->render();


            $mpdf = new Mpdf();
            $mpdf->WriteHTML($Html);

            $mpdf->Output('Purchase_Return.pdf', 'D');

        // } catch (\Exception $e) {
        //     return response()->json(['error' => 'Failed to generate PDF'], 500);
        // }
    }

}
