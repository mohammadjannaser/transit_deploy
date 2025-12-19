<?php

namespace App\Http\Controllers;


use DB;
use Carbon\Carbon;
use App\Models\Role;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Warehouse;
use App\Models\Adjustment;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian; 
use App\Models\ProductVariant;
use App\Services\DateFormatter;
use App\Models\AdjustmentDetail;
use App\Services\ProductService;
use App\Enum\IdentifierOperation;
use App\Models\product_warehouse;
use App\Models\WarehouseStatement;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Services\UniqIdentifierService;
use App\Models\ProductUniqueNumberOperation;
use App\Services\UserAccountWarehouseService;

class AdjustmentController extends BaseController
{

    //------------ Show All Adjustement  -----------\\

    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Adjustment::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $columns = array(0 => 'Ref', 1 => 'warehouse_id', 2 => 'date');
        $param = array(0 => 'like', 1 => '=', 2 => '=');
        $data = array();

        $Adjustments = Adjustment::with('warehouse')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $Adjustments->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Adjustments = $Adjustments->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        foreach ($Adjustments as $Adjustment) {
            $formatedDate=DateFormatter::format($Adjustment->date);
            $item['id'] = $Adjustment->id;
            $item['date'] = $formatedDate;
            $item['Ref'] = $Adjustment->Ref;
            $item['warehouse_name'] = $Adjustment['warehouse']->name;
            $item['items'] = $Adjustment->items;
            $data[] = $item;
        }

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return response()->json([
            'adjustments' => $data,
            'totalRows' => $totalRows,
            'warehouses' => $warehouses,
        ]);
    }

    //------------ Store New Adjustement -----------\\

    public function store(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Adjustment::class);
        request()->validate([
            'warehouse_id' => 'required',
        ]);

        \DB::transaction(function () use ($request) {
            $order = new Adjustment;
            $order->date = $request->date;
            $order->hijri_date = Jalalian::fromDateTime($request->date)->format('Y/m/d');
            $order->warehouse_id = $request->warehouse_id;
            $order->notes = $request->notes;
            $order->items = sizeof($request['details']);
            $order->user_id = Auth::user()->id;
            $order->save();

            $data = $request['details'];
            $i = 0;

            foreach ($data as $key => $value) {

                $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);

                $orderDetails = [
                    'adjustment_id' => $order->id,
                    'quantity' => $value['quantity'],
                    'product_id' => $value['product_id'],
                    'product_variant_id' => $value['product_variant_id'],
                    'type' => $value['type'],
                    'combo_type' => $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,
                ];
                $adjustment_detail_id = AdjustmentDetail::create($orderDetails)->id;

                $add_or_sub = null;

                if ($value['type'] == "add") {
                    $add_or_sub = "add";

                    ProductService::adjustStock(
                        $value['product_id'],
                        $order->warehouse_id,
                        $value['quantity'],
                        'increment',
                        null,
                        $value['product_variant_id'] ?? null
                    );

                    

                    if ($value['is_unique_product_identifier_set'] && count($value['addIdentifiers'])) {
                        UniqIdentifierService::handleItendifierOperation($value['addIdentifiers'], $value['product_id'],
                         $order->warehouse_id, $value['product_variant_id'], true, 
                         IdentifierOperation::ADJUSTMENT_ADD, $order->id, 
                         $adjustment_detail_id, $order->Ref, 'adjustmentCreate');
                    }
                    
                } else {
                    $add_or_sub = "sub";
                    
                    ProductService::adjustStock(
                        $value['product_id'],
                        $order->warehouse_id,
                        $value['quantity'],
                        'decrement',
                        null,
                        $value['product_variant_id'] ?? null
                    );

                    if ($value['is_unique_product_identifier_set'] && count($value['subIdentifiers'])) {
                        UniqIdentifierService::handleItendifierOperation($value['subIdentifiers'], $value['product_id'],
                        $order->warehouse_id, $value['product_variant_id'], false, 
                        IdentifierOperation::ADJUSTMENT_SUBTRACT, $order->id, 
                        $adjustment_detail_id, $order->Ref, 'Adjustment Decrement');
                    }
                }

                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $order->id,
                    'product_id' => $value['product_id'],
                    'warehouse_id' => $order->warehouse_id,
                    'type' => 'adjustment',
                    'quantity' => $value['quantity'],
                    'add_or_sub' => $add_or_sub,
                    'date' => $order->date,
                    'hijri_date' => $order->hijri_date,
                    'ref' => $order->Ref,
                ]);

              
               
            }
        }, 10);

        return response()->json(['success' => true]);
    }

    //--------------- Update Adjustment ----------------------\\

    public function update(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Adjustment::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $current_adjustment = Adjustment::findOrFail($id);
        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $current_adjustment);
        }
        request()->validate([
            'warehouse_id' => 'required',
        ]);

        DB::transaction(function () use ($request, $id, $current_adjustment) {

            $old_adjustment_details = AdjustmentDetail::where('adjustment_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            $new_adjustment_details = $request['details'];
            $length = sizeof($new_adjustment_details);

            $new_products_id = [];
            foreach ($new_adjustment_details as $new_detail) {
                $new_products_id[] = $new_detail['id'];
            }

            $old_products_id = [];
            foreach ($old_adjustment_details as $key => $value) {
                $old_products_id[] = $value->id;

                if ($value['type'] == "add") {
                    Log::info('old detail decremented if type is added',['quantity' => $value['quantity']]);
                    
                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_adjustment->warehouse_id,
                        $value['quantity'],
                        'decrement',
                        null,
                        $value['product_variant_id'] ?? null
                    );

                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                        UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_ADD,$id,$value['product_id']);
                    }
                } else {
                    Log::info('old detail decremented if type is sub',['quantity' => $value['quantity']]);

                    
                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_adjustment->warehouse_id,
                        $value['quantity'],
                        'increment',
                        null,
                        $value['product_variant_id'] ?? null
                    );
                    
                }

                if (!in_array($old_products_id[$key], $new_products_id)) {
                    $AdjustmentDetail = AdjustmentDetail::findOrFail($value->id);
                    $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                    if ($is_unique_product_identifier_set) {
                        UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_ADD,$id,$value['product_id']);
                        UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_SUBTRACT,$id,$value['product_id']);
                    }
                    $AdjustmentDetail->delete();
                }
            }
            $add_or_sub = null;
            foreach ($new_adjustment_details as $key => $product_detail) {

                $product = $product_detail['product_variant_id'] ? ProductVariant::find($product_detail['product_variant_id']) : Product::find($product_detail['product_id']);

                if ($product_detail['type'] == "add") {
                    $add_or_sub = "add";
                    Log::info('new detail incremented if type is added',['quantity' => $product_detail['quantity']]);
                    ProductService::adjustStock(
                        $product_detail['product_id'],
                        $current_adjustment->warehouse_id,
                        $product_detail['quantity'],
                        'increment',
                        null,
                        $product_detail['product_variant_id'] ?? null
                    );
                } else {
                    Log::info('new detail decremented if type is added',['quantity' => $product_detail['quantity']]);

                    $add_or_sub = "sub";
                    ProductService::adjustStock(
                        $product_detail['product_id'],
                        $current_adjustment->warehouse_id,
                        $product_detail['quantity'],
                        'decrement',
                        null,
                        $product_detail['product_variant_id'] ?? null
                    );
                }
                WarehouseStatement::where('record_id', $id)->where('type', 'adjustment')->forceDelete();
                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $id,
                    'product_id' => $product_detail['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'type' => 'adjustment',
                    'quantity' => $product_detail['quantity'],
                    'add_or_sub' => $add_or_sub,
                    'date' => $request->date,
                    'hijri_date' => Jalalian::fromDateTime($request->date)->format('Y/m/d'),
                    'ref' => $current_adjustment->Ref,
                ]);

                $orderDetails['adjustment_id'] = $id;
                $orderDetails['quantity'] = $product_detail['quantity'];
                $orderDetails['product_id'] = $product_detail['product_id'];
                $orderDetails['product_variant_id'] = $product_detail['product_variant_id'];
                $orderDetails['type'] = $product_detail['type'];
                $orderDetails['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;

                if (!in_array($product_detail['id'], $old_products_id)) {
                    $adjustment_detail = AdjustmentDetail::Create($orderDetails);

                    $adjustment_detail_id = $adjustment_detail->id;
                } else {
                    
                    $detail = AdjustmentDetail::find($product_detail['id']);

                    if ($detail) {
                        $detail->fill($orderDetails); // Update attributes
                        $detail->save(); // Save and trigger events
                    }
                    $adjustment_detail_id = $product_detail['id'];
                }

                if ($product_detail['type'] == 'add') {


                    if ($product_detail['is_unique_product_identifier_set'] && count($product_detail['addIdentifiers'])) {
                    
                         UniqIdentifierService::handleItendifierOperation($product_detail['addIdentifiers'], $product_detail['product_id'],
                         $request->warehouse_id, $product_detail['product_variant_id'], true,
                         IdentifierOperation::ADJUSTMENT_ADD, $id, 
                         $adjustment_detail_id, $current_adjustment->Ref, 'adjustmentCreate');
                    
                    }
                } else {

                    if (isset($product_detail['is_unique_product_identifier_set'])) {
                        if (isset($product_detail['subIdentifiers']) && is_array($product_detail['subIdentifiers'])) {

             
                            UniqIdentifierService::handleItendifierOperation($product_detail['subIdentifiers'], $product_detail['product_id'],
                            $request->warehouse_id, $product_detail['product_variant_id'], false,
                            IdentifierOperation::ADJUSTMENT_SUBTRACT, $id, 
                            $adjustment_detail_id, $current_adjustment->Ref, 'adjustmentSub');
                        }
                    }
                }
            }

            $current_adjustment->update([
                'warehouse_id' => $request['warehouse_id'],
                'notes' => $request['notes'],
                'date' => $request['date'],
                'hijri_Date' => Jalalian::fromDateTime($request['date'])->format('Y/m/d'),
                'items' => $length,
            ]);
        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ Delete Adjustement -----------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Adjustment::class);

        \DB::transaction(function () use ($id, $request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_adjustment = Adjustment::findOrFail($id);
            $old_adjustment_details = AdjustmentDetail::where('adjustment_id', $id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();
            WarehouseStatement::where('record_id', $id)->where('type', 'adjustment')->delete();

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $current_adjustment);
            }

            foreach ($old_adjustment_details as $key => $value) {

                if ($value['type'] == "add") {

                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_adjustment->warehouse_id,
                        $value['quantity'],
                        'decrement',
                        null,
                        $value['product_variant_id'] ?? null
                    );
                } else {

                    ProductService::adjustStock(
                        $value['product_id'],
                        $current_adjustment->warehouse_id,
                        $value['quantity'],
                        'increment',
                        null,
                        $value['product_variant_id'] ?? null
                    );
                }
            }
            $is_unique_product_identifier_set = Product::where('id', $value->product_id)->pluck('is_unique_product_identifier_set');

            if ($is_unique_product_identifier_set) {

                UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_ADD,$id,$value['product_id']);
                UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_SUBTRACT,$id,$value['product_id']);
            }

            $current_adjustment->details()->delete();
            $current_adjustment->update([
                'deleted_at' => Carbon::now(),
            ]);
        }, 10);

        return response()->json(['success' => true], 200);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Adjustment::class);
        \DB::transaction(function () use ($request) {
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $adjustment_id) {
                WarehouseStatement::where('record_id', $adjustment_id)->where('type', 'adjustment')->delete();
                $current_adjustment = Adjustment::findOrFail($adjustment_id);
                $old_adjustment_details = AdjustmentDetail::where('adjustment_id', $adjustment_id)->where('combo_type','!=',ComboType::COMBO_SUB)->get();

                if (!$view_records) {
                    $this->authorizeForUser($request->user('api'), 'check_record', $current_adjustment);
                }

                foreach ($old_adjustment_details as $key => $value) {
                    if ($value['type'] == "add") {
                        $is_unique_product_identifier_set = Product::where('id', $value->product_id)->pluck('is_unique_product_identifier_set');
                        if ($is_unique_product_identifier_set) {
                            UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_ADD,$adjustment_id,$value['product_id']);
                        }

                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_adjustment->warehouse_id,
                            $value['quantity'],
                            'decrement',
                            null,
                            $value['product_variant_id'] ?? null
                        );
                    } else {


                        $is_unique_product_identifier_set = Product::where('id', $value['product_id'])->pluck('is_unique_product_identifier_set');

                        if ($is_unique_product_identifier_set) {

                            UniqIdentifierService::deleteOperations(IdentifierOperation::ADJUSTMENT_SUBTRACT,$adjustment_id,$value['product_id']);
                        }
                        ProductService::adjustStock(
                            $value['product_id'],
                            $current_adjustment->warehouse_id,
                            $value['quantity'],
                            'increment',
                            null,
                            $value['product_variant_id'] ?? null
                        );
                    }
                }
                $current_adjustment->details()->delete();

                $current_adjustment->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }
        }, 10);

        return response()->json(['success' => true], 200);
    }

  
    //---------------- Show Form Create Adjustment ---------------\\

    public function create(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Adjustment::class);

        $user_auth = auth()->user();
       $warehouses =  UserAccountWarehouseService::getWarehouses($user_auth);
        $settings = Setting::first();

        $unique_product_identifiers = collect([
            'custom_unique_number1' => $settings->custom_unique_number1,
            'custom_unique_number2' => $settings->custom_unique_number2,
            'custom_unique_number3' => $settings->custom_unique_number3,
        ])
            ->filter(function ($value) {
                return !is_null($value) && $value !== ''; 
            })
            ->toArray(); 

        return response()->json([
            'warehouses' => $warehouses,
            'unique_product_identifiers' => $unique_product_identifiers,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
        ]);
    }

    //-------------Show Form Edit Adjustment-----------\\

    public function edit(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Adjustment::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Adjustment_data = Adjustment::with('details.product')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $details = array();
        if (!$view_records) {
            // Check If User->id === Adjustment->id
            $this->authorizeForUser($request->user('api'), 'check_record', $Adjustment_data);
        }
        if ($Adjustment_data->warehouse_id) {
            if (
                Warehouse::where('id', $Adjustment_data->warehouse_id)
                    ->where('deleted_at', '=', null)
                    ->first()
            ) {
                $adjustment['warehouse_id'] = $Adjustment_data->warehouse_id;
            } else {
                $adjustment['warehouse_id'] = '';
            }
        } else {
            $adjustment['warehouse_id'] = '';
        }

        $adjustment['notes'] = $Adjustment_data->notes;
        $adjustment['date'] = $Adjustment_data->date;

        $detail_id = 0;

        $Adjustment_data['details'] = $Adjustment_data['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Adjustment_data['details'] as $detail) {

            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('warehouse_id', $Adjustment_data->warehouse_id)
                    ->first();

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $data['id'] = $detail->id;
                $data['detail_id'] = $detail_id += 1;
                $data['quantity'] = $detail->quantity;
                $data['qte_copy'] = $detail->quantity;
                $data['product_id'] = $detail->product_id;
                $data['product_variant_id'] = $detail->product_variant_id;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                $data['name'] = $detail['product']['name'];
                $data['current'] = $item_product ? $item_product->qte : 0;
                $data['type'] = $detail->type;
                $data['unit'] = $detail['product']['unit']->ShortName;
                $item_product ? $data['del'] = 0 : $data['del'] = 1;
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)
                    ->where('warehouse_id', $Adjustment_data->warehouse_id)
                    ->where('product_variant_id', '=', null)
                    ->first();

                $data['id'] = $detail->id;
                $data['detail_id'] = $detail_id += 1;
                $data['quantity'] = $detail->quantity;
                $data['qte_copy'] = $detail->quantity;

                $data['product_id'] = $detail->product_id;
                $data['product_variant_id'] = null;
                $data['code'] = $detail['product']['code'];
                $data['name'] = $detail['product']['name'];
                $data['current'] = $item_product ? $item_product->qte : 0;
                $data['type'] = $detail->type;
                $data['unit'] = $detail['product']['unit']->ShortName;

                $item_product ? $data['del'] = 0 : $data['del'] = 1;


                $data['is_unique_product_identifier_set'] = $detail['product']['is_unique_product_identifier_set'];

                $data['addIdentifiers'] = [];
                $data['subIdentifiers'] = [];

                if ($data['is_unique_product_identifier_set']) {
                    if ($detail->type == 'add') {
                        $data['addIdentifiers'] = UniqIdentifierService::fetchUniqueIdentifiers(IdentifierOperation::ADJUSTMENT_ADD,$detail->id);
                    } else {                        
                        $data['subIdentifiers'] = UniqIdentifierService::fetchUniqueIdentifiers(IdentifierOperation::ADJUSTMENT_SUBTRACT,$detail->id);
                    }

                }
            }

            $details[] = $data;
        }

        $user_auth = auth()->user();
        $warehouses= UserAccountWarehouseService::getWarehouses($user_auth);
        $settings = Setting::first();


        return response()->json([
            'details' => $details,
            'adjustment' => $adjustment,
            'warehouses' => $warehouses,
            'is_unique_product_identifier_set' => $settings->is_unique_product_identifier_set,
            'unique_product_identifiers' => UniqIdentifierService::uniqueNumberNames(),
        ]);
    }

    //---------------- Get Details Adjustment-----------------\\

    public function Adjustment_detail(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'view', Adjustment::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Adjustment_data = Adjustment::with('details.product.unit')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $details = array();
        if (!$view_records) {
            $this->authorizeForUser($request->user('api'), 'check_record', $Adjustment_data);
        }
        $formatedDate=DateFormatter::format($Adjustment_data->date);
        $Adjustment['Ref'] = $Adjustment_data->Ref;
        $Adjustment['date'] = $formatedDate;
        $Adjustment['note'] = $Adjustment_data->notes;
        $Adjustment['warehouse'] = $Adjustment_data['warehouse']->name;

        $Adjustment_data['details'] = $Adjustment_data['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Adjustment_data['details'] as $detail) {
            if ($detail->product_variant_id) {

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)
                    ->first();

                $data['quantity'] = $detail->quantity;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                $data['name'] = $detail['product']['name'];
                $data['unit'] = $detail['product']['unit']->ShortName;
                $data['type'] = $detail->type;
            } else {

                $data['quantity'] = $detail->quantity;
                $data['code'] = $detail['product']['code'];
                $data['name'] = $detail['product']['name'];
                $data['type'] = $detail->type;
                $data['unit'] = $detail['product']['unit']->ShortName;
            }

            $details[] = $data;
        }

        return response()->json([
            'details' => $details,
            'adjustment' => $Adjustment,
        ]);
    }


}
