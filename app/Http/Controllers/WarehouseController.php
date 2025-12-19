<?php

namespace App\Http\Controllers;

use App\Http\Resources\WarehouseResource;
use App\Models\CustomBillSetting;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\product_warehouse;
use App\Models\SystemBill;
use App\Models\Warehouse;
use App\Services\UserAccountWarehouseService;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;

class WarehouseController extends Controller
{

    //----------- GET ALL  Warehouse --------------\\

    public function index(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Warehouse::class);

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $warehouses = Warehouse::whereNull('deleted_at')->search($request);


        $totalRows = $warehouses->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $warehouses = $warehouses->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        return WarehouseResource::collection($warehouses)->additional([
            'totalRows' => $totalRows,
        ]);
    }
    public function getWarehouses()
    {
        $warehouses = Warehouse::whereNull('deleted_at')->where('is_branch', true)->get();
        return response()->json(['warehouses' => $warehouses]);
    }

    //----------- Store new Warehouse --------------\\

    public function store(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Warehouse::class);

        request()->validate([
            'name' => 'required',
        ]);

        \DB::transaction(function () use ($request) {
            $logo = 'no-image.png';

            if ($request->hasFile('logo')) {
                $image = $request->file('logo');
                $logo = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $image->getClientOriginalName());

                $image_resize = Image::make($image->getRealPath());
                $image_resize->resize(200, 200);

                $logosPath = public_path('/images/logos/');
                if (!file_exists($logosPath)) {
                    mkdir($logosPath, 0777, true);
                }

                $image_resize->save($logosPath . $logo);
            }
            $Warehouse = new Warehouse;
            $Warehouse->name = $request['name'];
            $Warehouse->mobile = $request['mobile'];
            $Warehouse->country = $request['country'];
            $Warehouse->city = $request['city'];
            $Warehouse->zip = $request['zip'];
            $Warehouse->email = $request['email'];
            $Warehouse->footer = $request['footer'] ?? null;
            
            $Warehouse->is_branch =  $request['type'] == "branch" ? 1 : 0;

            $Warehouse->logo = $logo;
            $Warehouse->save();
            $systemBill = SystemBill::first()->toArray();
            $customBill = CustomBillSetting::first()->toArray();
            $customBill['warehouse_id'] = $Warehouse->id;
            $systemBill['warehouse_id'] = $Warehouse->id;
            SystemBill::create($systemBill);
            CustomBillSetting::create($customBill);
            $products = Product::where('deleted_at', '=', null)
                ->pluck('id')
                ->toArray();

            if ($products) {
                foreach ($products as $product) {
                    $product_warehouse = [];
                    $Product_Variants = ProductVariant::where('product_id', $product)
                        ->where('deleted_at', null)
                        ->get();

                    if ($Product_Variants->isNotEmpty()) {
                        foreach ($Product_Variants as $product_variant) {

                            $product_warehouse[] = [
                                'product_id' => $product,
                                'warehouse_id' => $Warehouse->id,
                                'product_variant_id' => $product_variant->id,
                            ];
                        }
                    } else {
                        $product_warehouse[] = [
                            'product_id' => $product,
                            'warehouse_id' => $Warehouse->id,
                            'product_variant_id' => null,
                        ];
                    }

                    product_warehouse::insert($product_warehouse);
                }
            }

        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ function show -----------\\

    public function show($id)
    {
    }

    //-----------Update Warehouse --------------\\

    public function update(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Warehouse::class);

        request()->validate([
            'name' => 'required',
        ]);
        $warehouse = Warehouse::where('id', $id)->first();
        $logo = $warehouse->logo;

        $filename = $logo;

        // Handle new image upload
        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $filename = rand(11111111, 99999999) . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $image->getClientOriginalName());

            $image_resize = Image::make($image->getRealPath());
            $image_resize->save(public_path('/images/logos/' . $filename));

            // Delete old image
            if ($logo && $logo !== 'no-image.png') {
                $oldImagePath = public_path('/images/logos/' . $logo);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
        }
        $removeWarehouseLogo = filter_var($request->input('remove_warehouse_logo'), FILTER_VALIDATE_BOOLEAN);

        if ($removeWarehouseLogo) {
            $filename = 'no-image.png';
            if ($logo && $logo !== 'no-image.png') {
                $oldImagePath = public_path('/images/logos/' . $logo);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
        }
        $warehouse->update([
            'name' => $request['name'] ?? '',
            'mobile' => $request['mobile'] ?? '',
            'country' => $request['country'] ?? '',
            'city' => $request['city'] ?? '',
            'zip' => $request['zip'] ?? '',
            'email' => $request['email'] ?? '',
            'footer' => $request['footer'] ?? '',
            'is_branch' => $request['type'] == "branch" ? 1 : 0,
            'logo' => $filename,
        ]);
        return response()->json(['success' => true]);
    }

    //----------- Delete  Warehouse --------------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Warehouse::class);

        \DB::transaction(function () use ($id) {

            SystemBill::where('warehouse_id', $id)->delete();
            CustomBillSetting::where('warehouse_id', $id)->delete();
            Warehouse::whereId($id)->update([
                'deleted_at' => Carbon::now(),
            ]);

            product_warehouse::where('warehouse_id', $id)->update([
                'deleted_at' => Carbon::now(),
            ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Warehouse::class);

        \DB::transaction(function () use ($request) {
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $warehouse_id) {
                SystemBill::where('warehouse_id', $warehouse_id)->delete();
                CustomBillSetting::where('warehouse_id', $warehouse_id)->delete();
                Warehouse::whereId($warehouse_id)->update([
                    'deleted_at' => Carbon::now(),
                ]);

                product_warehouse::where('warehouse_id', $warehouse_id)->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }

        }, 10);

        return response()->json(['success' => true]);
    }

    //----------- GET ALL  Warehouse --------------\\

    public function Get_Warehouses()
    {
        $Warehouses = Warehouse::where('deleted_at', '=', null)->get();
        return response()->json($Warehouses);
    }

}
