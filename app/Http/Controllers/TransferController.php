<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Unit;
use App\Models\People;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Transfer;
use App\Models\Warehouse;
use App\Models\SystemBill;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\UserWarehouse;
use App\Models\ProductVariant;
use App\Models\TransferDetail;
use App\Services\DateFormatter;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use App\Models\WarehouseStatement;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Auth;
use App\Services\UniqIdentifierService;
use App\Models\ProductUniqueNumberOperation;
use App\Services\UserAccountWarehouseService;


class TransferController extends BaseController
{

    //------------ Show All Transfers  -----------\\
    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Transfer::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $columns = [0 => 'Ref', 1 => 'from_warehouse_id', 2 => 'to_warehouse_id', 3 => 'statut'];
        $param = [0 => 'like', 1 => '=', 2 => '=', 3 => 'like'];
        $data = array();

        $transfers = Transfer::with('from_warehouse', 'to_warehouse')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);


        $totalRows = $transfers->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $transfers = $transfers->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        $grandTotalInDifferentCurrencies = [];
        $totalItems = 0;
        foreach ($transfers as $transfer) {
            $formatedDate=DateFormatter::format($transfer->date);

            $item['id'] = $transfer->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $transfer->Ref;
            $item['from_warehouse'] = $transfer['from_warehouse']->name;
            $item['to_warehouse'] = $transfer['to_warehouse']->name;
            $item['GrandTotal'] = number_format($transfer->GrandTotal, 2);
            $item['currency'] = CurrencyService::getStoredCurrency($transfer->currency_id);
            $item['items'] = $transfer->items;
            $item['grandTotalWithCode'] = $item['GrandTotal'] . ' ' . $item['currency'];
            $totalItems += $transfer->items;
            $item['statut'] = $transfer->statut;
            $data[] = $item;

            if (!isset($grandTotalInDifferentCurrencies[$transfer->currency_id])) {
                $grandTotalInDifferentCurrencies[$transfer->currency_id] = 0;
            }
            $grandTotalInDifferentCurrencies[$transfer->currency_id] += $transfer->GrandTotal;

        }
        $grandTotalInDifferentCurrenciesFormatted = [];
        foreach ($grandTotalInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $rouundedAmount = round($amount, 2);
            $grandTotalInDifferentCurrenciesFormatted[] = "{$rouundedAmount}{$currencyCode}";

        }

        //get warehouses assigned to user
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return response()->json([
            'totalRows' => $totalRows,
            'warehouses' => $warehouses,
            'transfers' => $data,
            'totalItems' => $totalItems,
            'grandTotalInDifferentCurrencies' => implode(' | ', $grandTotalInDifferentCurrenciesFormatted)
        ]);
    }

    //------------ Store New Transfer -----------\\

    public function store(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Transfer::class);

        request()->validate([
            'transfer.from_warehouse' => 'required',
            'transfer.to_warehouse' => 'required',
        ]);

        \DB::transaction(function () use ($request) {
            $order = new Transfer;

            $order->date = $request->transfer['date'];
            $order->hijri_date = Jalalian::fromDateTime($request->transfer['date'])->format('Y/m/d');
    
            $order->from_warehouse_id = $request->transfer['from_warehouse'];
            $order->to_warehouse_id = $request->transfer['to_warehouse'];
            $order->items = sizeof($request['details']);
            $order->tax_rate = $request->transfer['tax_rate'] ? $request->transfer['tax_rate'] : 0;
            $order->TaxNet = $request->transfer['TaxNet'] ? $request->transfer['TaxNet'] : 0;
            $order->discount = $request->transfer['discount'] ? $request->transfer['discount'] : 0;
            $order->shipping = $request->transfer['shipping'] ? $request->transfer['shipping'] : 0;
            $order->statut = $request->transfer['statut'];
            $order->notes = $request->transfer['notes'];
            $order->GrandTotal = $request['GrandTotal'];
            $order->currency_id = $request->transfer['currency_id'];
            $order->user_id = Auth::user()->id;
            $order->save();

            $data = $request['details'];

            foreach ($data as $key => $value) {

                $unit = Unit::where('id', $value['purchase_unit_id'])->first();

                $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);
                

                if ($request->transfer['statut'] == "completed") {
                    if ($value['product_variant_id'] !== null) {


                        //--------- eliminate the quantity ''from_warehouse''--------------\\

                        ProductService::adjustStock(
                            $value['product_id'],
                            $request->transfer['from_warehouse'],
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );



                        ProductService::adjustStock(
                            $value['product_id'],
                            $request->transfer['to_warehouse'],
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );

                    } else {

                        //--------- eliminate the quantity ''from_warehouse''--------------\\
                        ProductService::adjustStock(
                            $value['product_id'],
                            $request->transfer['from_warehouse'],
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );


                        //--------- ADD the quantity ''TO_warehouse''------------------\\
                        ProductService::adjustStock(
                            $value['product_id'],
                            $request->transfer['to_warehouse'],
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );
                    }

                } elseif ($request->transfer['statut'] == "sent") {
                    ProductService::adjustStock(
                        $value['product_id'],
                        $request->transfer['from_warehouse'],
                        $value['quantity'],
                        'decrement',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );

                }

                $orderDetails['transfer_id'] = $order->id;
                $orderDetails['quantity'] = $value['quantity'];
                $orderDetails['purchase_unit_id'] = $value['purchase_unit_id'];
                $orderDetails['product_id'] = $value['product_id'];
                $orderDetails['product_variant_id'] = $value['product_variant_id'];
                $orderDetails['cost'] = $value['Net_cost'];
                $orderDetails['TaxNet'] = $value['tax_percent'];
                $orderDetails['tax_method'] = $value['tax_method'];
                $orderDetails['discount'] = $value['discount'];
                $orderDetails['currency_id'] = $value['currency_id'];
                $orderDetails['discount_method'] = $value['discount_Method'];
                $orderDetails['total'] = $value['subtotal'];
                $orderDetails['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;


                //!statements
                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $order->id,
                    'warehouse_id' => $request->transfer['from_warehouse'],
                    'unit_id' => $value['purchase_unit_id'],
                    'product_id' => $value['product_id'],
                    'currency_id' => $value['currency_id'],
                    'type' => 'transfer',
                    'quantity' => $value['quantity'],
                    'value' => $value['Net_cost'],
                    'add_or_sub' => 'sub',
                    'date' => $order->date,
                    'hijridate' => $order->hijridate,
                    'ref' => $order->Ref,
                ]);
                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $order->id,
                    'warehouse_id' => $request->transfer['to_warehouse'],
                    'unit_id' => $value['purchase_unit_id'],
                    'product_id' => $value['product_id'],
                    'currency_id' => $value['currency_id'],
                    'type' => 'transfer',
                    'quantity' => $value['quantity'],
                    'value' => $value['Net_cost'],
                    'add_or_sub' => 'add',
                    'date' => $order->date,
                    'hijri_date' => $order->hijri_date,
                    'ref' => $order->Ref,
                ]);

                $tansfer_details_id = TransferDetail::create($orderDetails)->id;

                // dd($value['identifiers']);

                if (isset($value['is_unique_product_identifier_set'])) {
                    if (isset($value['identifiers']) && is_array($value['identifiers'])) {
              
                        UniqIdentifierService::handleItendifierOperation($value['identifiers'], 
                        $value['product_id'], $order->to_warehouse_id, $value['product_variant_id'],
                         true, 'transfer', $order->id, $tansfer_details_id, $order->Ref, 'Transfer Create');
                    }
                }
            }

        }, 10);

        return response()->json(['success' => true]);
    }

    //------------- Update Transfer -----------\\

    public function update(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Transfer::class);

        request()->validate([
            'transfer.to_warehouse' => 'required',
            'transfer.from_warehouse' => 'required',
        ]);

        DB::transaction(function () use ($request, $id) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Transfer = Transfer::findOrFail($id);

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $current_Transfer);
            }

            $Old_Details = TransferDetail::where('transfer_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            $data = $request['details'];
            $Trans = $request->transfer;
            $new_products_id = [];
            foreach ($data as $new_detail) {
                $new_products_id[] = $new_detail['id'];
            }
            $old_products_id = [];
            foreach ($Old_Details as $key => $value) {
                $old_products_id[] = $value->id;
            

                if ($value['purchase_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                } else {
                    $product_unit_purchase_id = Product::with('unitPurchase')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                }

                $old_products_id[] = $value->id;

                if ($value['purchase_unit_id'] !== null) {

                    if ($current_Transfer->statut == "completed") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->from_warehouse_id,
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );


                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->to_warehouse_id,
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );

                    } elseif ($current_Transfer->statut == "sent") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->from_warehouse_id,
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );


                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->to_warehouse_id,
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );
                    }

                    if (!in_array($old_products_id[$key], $new_products_id)) {
                        $TransferDetail = TransferDetail::findOrFail($value->id);
                        $TransferDetail->delete();

                        
                        $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                        if ($is_unique_product_identifier_set) {

                            UniqIdentifierService::deleteOperations('transfer',$value->id,$value['product_id']);  

                        }
                    }
                }

            }
            WarehouseStatement::where('record_id', $id)->where('type', 'transfer')->forceDelete();
            // Update Data with New request
            foreach ($data as $key => $product_detail) {

                $product = $product_detail['product_variant_id'] ? ProductVariant::find($product_detail['product_variant_id']) : Product::find($product_detail['product_id']);
                

                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $current_Transfer->id,
                    'warehouse_id' => $request->transfer['from_warehouse'],
                    'unit_id' => $product_detail['purchase_unit_id'],
                    'product_id' => $product_detail['product_id'],
                    'currency_id' => $product_detail['currency_id'],
                    'type' => 'transfer',
                    'quantity' => $product_detail['quantity'],
                    'value' => $product_detail['Net_cost'],
                    'add_or_sub' => 'sub',
                    'date' => $Trans['date'],
                    'hijri_date' => Jalalian::fromDateTime($Trans['date'])->format('Y/m/d'),
                    'ref' => $current_Transfer->Ref,
                ]);
                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $current_Transfer->id,
                    'warehouse_id' => $request->transfer['to_warehouse'],
                    'unit_id' => $product_detail['purchase_unit_id'],
                    'product_id' => $product_detail['product_id'],
                    'currency_id' => $product_detail['currency_id'],
                    'type' => 'transfer',
                    'quantity' => $product_detail['quantity'],
                    'value' => $product_detail['Net_cost'],
                    'add_or_sub' => 'add',
                    'date' => $Trans['date'],
                    'hijri_date' => Jalalian::fromDateTime($Trans['date'])->format('Y/m/d'),
                    'ref' => $current_Transfer->Ref,
                ]);
                if ($product_detail['no_unit'] !== 0) {
                    $unit = Unit::where('id', $product_detail['purchase_unit_id'])->first();

                    if ($Trans['statut'] == "completed") {
                        ProductService::adjustStock(
                            $product_detail['product_id'],
                            $Trans['from_warehouse'],
                            $product_detail['quantity'],
                            'decrement',
                            $unit,
                            $product_detail['product_variant_id'] ?? null
                        );


                        ProductService::adjustStock(
                            $product_detail['product_id'],
                            $Trans['to_warehouse'],
                            $product_detail['quantity'],
                            'increment',
                            $unit,
                            $product_detail['product_variant_id'] ?? null
                        );

                    } elseif ($Trans['statut'] == "sent") {

                        ProductService::adjustStock(
                            $product_detail['product_id'],
                            $Trans['from_warehouse'],
                            $product_detail['quantity'],
                            'decrement',
                            $unit,
                            $product_detail['product_variant_id'] ?? null
                        );


                        ProductService::adjustStock(
                            $product_detail['product_id'],
                            $Trans['to_warehouse'],
                            $product_detail['quantity'],
                            'increment',
                            $unit,
                            $product_detail['product_variant_id'] ?? null
                        );
                    }


                    $TransDetail = [
                        'transfer_id' => $id,
                        'quantity' => $product_detail['quantity'],
                        'purchase_unit_id' => $product_detail['purchase_unit_id'],
                        'product_id' => $product_detail['product_id'],
                        'product_variant_id' => $product_detail['product_variant_id'],
                        'cost' => $product_detail['Unit_cost'],
                        'TaxNet' => $product_detail['tax_percent'],
                        'tax_method' => $product_detail['tax_method'],
                        'discount' => $product_detail['discount'],
                        'discount_method' => $product_detail['discount_Method'],
                        'total' => $product_detail['subtotal'],
                        'currency_id' => $product_detail['currency_id'] ?? $Trans['currency_id'],
                        'combo_type' => $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,
                    ];

                    // Handle creating or updating TransferDetail
                    if (!in_array($product_detail['id'], $old_products_id)) {
                        $transferDetail = TransferDetail::create($TransDetail);
                    } else {
                        TransferDetail::where('id', $product_detail['id'])->update($TransDetail);
                        $transferDetail = TransferDetail::find($product_detail['id']);
                    }

                    if (isset($product_detail['is_unique_product_identifier_set'])) {
                        if (isset($product_detail['identifiers']) && is_array($product_detail['identifiers'])) {
                        
                            // If no match found, dump the identifiers array for debugging
                            UniqIdentifierService::handleItendifierOperation($product_detail['identifiers'], 
                            $product_detail['product_id'], $current_Transfer->to_warehouse_id, $product_detail['product_variant_id'],
                             true, 'transfer', $current_Transfer->id, $transferDetail->id, $current_Transfer->Ref, 'Transfer Update');
                        }
                    }



                }
            }
            $current_Transfer->update([
                'to_warehouse_id' => $Trans['to_warehouse'],
                'from_warehouse_id' => $Trans['from_warehouse'],
                'date' => $Trans['date'],
                'hijri_date' => Jalalian::fromDateTime($Trans['date'])->format('Y/m/d'),
                'notes' => $Trans['notes'],
                'statut' => $Trans['statut'],
                'currency_id' => $Trans['currency_id'],
                'items' => sizeof($request['details']),
                'tax_rate' => $Trans['tax_rate'] ? $Trans['tax_rate'] : 0,
                'TaxNet' => $Trans['TaxNet'] ? $Trans['TaxNet'] : 0,
                'discount' => $Trans['discount'] ? $Trans['discount'] : 0,
                'shipping' => $Trans['shipping'] ? $Trans['shipping'] : 0,
                'GrandTotal' => $request['GrandTotal'],
            ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ Delete Transfer -----------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Transfer::class);

        \DB::transaction(function () use ($id, $request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Transfer = Transfer::findOrFail($id);
            $Old_Details = TransferDetail::where('transfer_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            WarehouseStatement::where('record_id', $id)->where('type', 'transfer')->forceDelete();

            // Check If User Has Permission view All Records
            if (!$view_records) {
                // Check If User->id === current_Transfer->id
                $this->authorizeForUser($request->user('api'), 'check_record', $current_Transfer);
            }

            // Init Data with old Parametre
            foreach ($Old_Details as $key => $value) {
                //check if detail has purchase_unit_id Or Null
                if ($value['purchase_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['purchase_unit_id'])->first();
                } else {
                    $product_unit_purchase_id = Product::with('unitPurchase')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
                }

                $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                if ($is_unique_product_identifier_set) {
                    UniqIdentifierService::deleteOperations('transfer',$id,$value['product_id']);  
                }

                if ($current_Transfer->statut == "completed") {
                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_Transfer->from_warehouse_id,
                        $value['quantity'],
                        'increment',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );


                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_Transfer->to_warehouse_id,
                        $value['quantity'],
                        'decrement',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );

                } elseif ($current_Transfer->statut == "sent") {
                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_Transfer->from_warehouse_id,
                        $value['quantity'],
                        'increment',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );


                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_Transfer->to_warehouse_id,
                        $value['quantity'],
                        'decrement',
                        $unit,
                        $value['product_variant_id'] ?? null
                    );
                }

            }

            $current_Transfer->details()->delete();
            $current_Transfer->update([ 'deleted_at' => Carbon::now(), ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Transfer::class);

        \DB::transaction(function () use ($request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $Transfer_id) {
                WarehouseStatement::where('record_id', $Transfer_id)->where('type', 'transfer')->forceDelete();

                $current_Transfer = Transfer::findOrFail($Transfer_id);
                $Old_Details = TransferDetail::where('transfer_id', $Transfer_id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();

                // Check If User Has Permission view All Records
                if (!$view_records) {
                    // Check If User->id === Transfer->id
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_Transfer);
                }

                // Init Data with old Parametre
                foreach ($Old_Details as $key => $value) {


                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                         UniqIdentifierService::deleteOperations('transfer',$Transfer_id,$value['product_id']); 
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

                    if ($current_Transfer->statut == "completed") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->from_warehouse_id,
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );


                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->to_warehouse_id,
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );

                    } elseif ($current_Transfer->statut == "sent") {
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->from_warehouse_id,
                            $value['quantity'],
                            'increment',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );


                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_Transfer->to_warehouse_id,
                            $value['quantity'],
                            'decrement',
                            $unit,
                            $value['product_variant_id'] ?? null
                        );
                    }

                }

                $current_Transfer->details()->delete();
                $current_Transfer->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }

        }, 10);

        return response()->json(['success' => true]);
    }



    //------------- Show Form Edit Transfer-----------\\
    public function edit(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Transfer::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        // Eager load 'details' relationship with the 'product' and 'purchaseUnit' relationships
        $transfer_data = Transfer::with(['details.product.purchaseUnit'])
            ->whereNull('deleted_at')
            ->findOrFail($id);
        $details = [];

        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $transfer_data);
        }
        $currencies = Currency::all();

        // Initializing transfer data
        $transfer_data_currency = $transfer_data->currency_id;
        $filteredCurrencyTransfer = array_filter($currencies->toArray(), function ($currency) use ($transfer_data_currency) {
            return $currency['id'] == $transfer_data_currency;
        });
        $transfer = [
            'from_warehouse' => $transfer_data->from_warehouse_id,
            'to_warehouse' => $transfer_data->to_warehouse_id,
            'fromWarehouse' => $transfer_data->from_warehouse->name,
            'toWarehouse' => $transfer_data->to_warehouse->name,
            'ref' => $transfer_data->Ref,
            'date' => $transfer_data->date,
            'statut' => $transfer_data->statut,
            'notes' => $transfer_data->notes,
            'currency_id' => $transfer_data->currency_id,
            'currencyCode' => CurrencyService::getStoredCurrency($transfer_data->currency_id),
            'totalCurrencyId' => key($filteredCurrencyTransfer),
            'shipping' => $transfer_data->shipping,
            'TaxNet' => $transfer_data->TaxNet,
            'discount' => $transfer_data->discount,
            'tax_rate' => $transfer_data->tax_rate,
            'total' => $transfer_data->GrandTotal,
        ];

        $detail_id = 0;

        $transfer_data->details = $transfer_data->details->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });


        foreach ($transfer_data->details as $detail) {
            $unit = $detail->purchase_unit_id
                ? Unit::find($detail->purchase_unit_id)
                : $detail->product->unitPurchase;

            $relatedUnits = Unit::where('id', $detail->product->unit_id)
                ->orWhere('base_unit', $detail->product->unit_id)
                ->get()
                ->map(function ($unit) {
                    return [
                        'id' => $unit->id,
                        'unit_name' => $unit->name,
                        'base_unit' => $unit->base_unit,
                        'operator' => $unit->operator,
                        'operator_value' => $unit->operator_value,
                    ];
                });
            // dd($detail);
            $detail_currency = $detail->currency_id ?? $transfer_data->currency_id;
            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {
                return $currency['id'] == $detail_currency;
            });

            // Calculate stock based on unit's operator and value
            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->whereNull('deleted_at')
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('warehouse_id', $transfer_data->from_warehouse_id)
                    ->first();

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $del = $item_product ? 0 : 1;
                $product_variant_id = $detail->product_variant_id;
                $code = $productsVariants->name . '-' . $detail->product->code;

                if ($unit && $unit->operator == '/') {
                    $stock = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $stock = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $stock = 0;
                }
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->whereNull('deleted_at')
                    ->where('warehouse_id', $transfer_data->from_warehouse_id)
                    ->whereNull('product_variant_id')
                    ->first();

                $del = $item_product ? 0 : 1;
                $product_variant_id = null;
                $code = $detail->product->code;

                if ($unit && $unit->operator == '/') {
                    $stock = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $stock = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $stock = 0;
                }
            }
            $DiscountNet = $detail->discount;
            $price_after_discount = $detail->price - $DiscountNet;

            if ($detail->tax_method == '1') {
                $tax_price = $price_after_discount * ($detail->TaxNet / 100);
                $Net_price = $price_after_discount + $tax_price;
                $subtotal = ($Net_price * $detail->quantity);
            } else {
                $tax_price = $price_after_discount - ($price_after_discount / (1 + ($detail->TaxNet / 100)));
                $Net_price = $price_after_discount - $tax_price;
                $subtotal = ($price_after_discount * $detail->quantity);
            }


            if ($detail->product->is_unique_product_identifier_set) {  
                $filtered_identifiers = UniqIdentifierService::fetchUniqueIdentifiers('transfer',$detail->id);
            }
            
            $details[] = [
                'id' => $id,
                'DiscountNet' => $DiscountNet,
                'detail_id' => $detail_id += 1,
                'product_id' => $detail->product_id,
                'quantity' => $detail->quantity,
                'name' => $detail->product->name,
                'code' => $detail->product->code,
                'currentUnits' => $relatedUnits,
                'no_unit' => $unit ? 1 : 0,
                'is_unique_product_identifier_set' => $detail->product->is_unique_product_identifier_set,
                'Net_cost' => $detail->cost,
                'Unit_cost' => $detail->cost,
                'tax' => $detail->TaxNet,
                'tax_method' => $detail->tax_method,
                'tax_percent' => $detail->TaxNet,
                'etat' => 'current',
                'fix_cost' => $detail->product->cost,
                'qte_copy' => $detail->quantity,
                'subtotal' => $detail->total,
                'purchase_unit_id' => $detail->purchase_unit_id,
                'discount' => $detail->discount,
                'product_variant_id' => $product_variant_id,
                'currency_id' => $detail->currency_id ?? $transfer_data->currency_id,
                'currencyCode' => CurrencyService::getStoredCurrency($detail->currency_id ?? $transfer_data->currency_id),
                'unitPurchase' => $unit->ShortName,
                'discount_Method' => $detail->discount_method,

                'taxe' => $tax_price,
                'identifiers' => $filtered_identifiers ?? [],

                'currentIndex' => key($filteredCurrency),
                'stock' => $stock
            ];
        }
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);

        $settings = Setting::first();
        $system_bill = SystemBill::all();



        $unique_product_identifiers = collect([
            'custom_unique_number1' => $settings->custom_unique_number1,
            'custom_unique_number2' => $settings->custom_unique_number2,
            'custom_unique_number3' => $settings->custom_unique_number3,
        ])
            ->filter(function ($value) {
                return !is_null($value) && $value !== ''; // Exclude null and empty values
            })
            ->toArray(); // Convert the filtered collection to an array


        return response()->json([
            'details' => $details,
            'transfer' => $transfer,
            'warehouses' => $warehouses,
            'currencies' => $currencies,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'settings' => $settings,
            'is_negative_warehouse' => $settings->is_negative_warehouse,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'unique_product_identifiers' => $unique_product_identifiers
        ]);
    }

    //---------------- Get Details Transfer -----------------\\

    public function show(Request $request, $id)
    {


        $this->authorizeForUser($request->user('api'), 'view', Transfer::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Transfer_data = Transfer::with('details.product.unit')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);

        $details = array();
        // Check If User Has Permission view All Records
        if (!$view_records) {
            // Check If User->id === Transfer->id
            $this->authorizeForUser($request->user('api'), 'check_record', $Transfer_data);
        }
        $formatedDate = DateFormatter::format($Transfer_data->date);

        $transfer['date'] = $formatedDate;
        $transfer['note'] = $Transfer_data->notes;
        $transfer['Ref'] = $Transfer_data->Ref;
        $transfer['from_warehouse'] = $Transfer_data['from_warehouse']->name;
        $transfer['to_warehouse'] = $Transfer_data['to_warehouse']->name;
        $transfer['items'] = $Transfer_data->items;
        $transfer['currency'] = CurrencyService::getStoredCurrency($Transfer_data->currency_id);
        $transfer['statut'] = $Transfer_data->statut;
        $transfer['GrandTotal'] = number_format($Transfer_data->GrandTotal, 2);

        $Transfer_data['details'] = $Transfer_data['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Transfer_data['details'] as $detail) {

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

            $data['name'] = $detail['product']['name'];
            $data['quantity'] = number_format($detail->quantity, 2);
            $data['unit'] = $unit->ShortName;
            $data['total'] = number_format($detail->total, 2);
            $data['currency_id'] = CurrencyService::getStoredCurrency($detail->currency_id ?? $Transfer_data->currency_id);


            $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];

            if ($data['is_unique_product_identifier_set']) {
                $data['identifiers']  = UniqIdentifierService::fetchUniqueIdentifiers('transfer',$detail->id);
            }
            $details[] = $data;
        }


        $settings = Setting::first();

        return response()->json([
            'details' => $details,
            'transfer' => $transfer,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames()
        ]);
    }

    public function create(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Transfer::class);

        $user_auth = auth()->user();
        
        $clients = People::where('deleted_at', '=', null)->get(['id', 'name']);
        $settings = Setting::where('deleted_at', '=', null)->first();
        $system_bill = SystemBill::all();

        $warehouseData = $this->getWarehousesData();
        $moneyAccounts = $this->getMoneyAccountData();


        return response()->json([
            'warehouses' => $warehouseData['warehouses'],
            'defaultWarehouse' => $warehouseData['defaultWarehouse'],
            'currencies' => Currency::whereNull('deleted_at')->get(),
            'clients' => $clients,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'is_negative_warehouse' => $settings->is_negative_warehouse,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'is_averageCostVisible' => $user_auth->is_averageCostVisible,
            'is_billProfitVisible' => $user_auth->is_billProfitVisible,
            'currency_id' => Currency::where('default_currency', true)->first()->id,
            'moneyAccounts' => $moneyAccounts,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames()
        ]);
    }

}
