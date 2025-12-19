<?php

namespace App\Http\Controllers;

use DB;
use DateTime;
use Carbon\Carbon;
use App\Models\Unit;
use App\Models\Brand;
use App\utils\helpers;
use App\Models\Product;
use App\Models\Setting;
use \Gumlet\ImageResize;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Models\UserWarehouse;
use App\Models\ProductVariant;
use Illuminate\Validation\Rule;
use App\Models\ComboProductItem;
use App\Services\ProductService;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\Paginator;
use App\Http\Requests\ProductRequest;

use App\Services\UserAccountWarehouseService;
use Illuminate\Validation\ValidationException;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductsController extends BaseController
{

    //------------ Get ALL Products --------------\\

    public function index(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'view', Product::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $columns = [0 => 'name', 1 => 'category_id', 2 => 'brand_id', 3 => 'code'];
        $param = [0 => 'like', 1 => '=', 2 => '=', 3 => 'like'];
        $data = array();

        $products = Product::with('unit', 'category', 'brand') ->whereNull('deleted_at')->filter($request, $columns, $param);


        $totalRows = $products->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $products = $products->offset($offSet)->limit($perPage)->orderBy($order, $dir)->get();

        foreach ($products as $product) {

            $item['id'] = $product->id;
            $item['code'] = $product->code;
            $item['name'] = $product->name;
            $item['type_product'] = $product->type_product;
            $item['category'] = $product['category']->name;
            $item['brand'] = $product['brand'] ? $product['brand']->name : 'N/D';
            $item['unit'] = $product['unit']->ShortName ?? 'N/D';
            $item['unit_sale'] = Unit::where('id', $product->unit_sale_id)->first()->ShortName ?? 'N/D';
            $item['unit_purchase'] = Unit::where('id', $product->unit_purchase_id)->first()->ShortName ?? 'N/D';
            $item['price'] = number_format($product->price, 2) . ' ' . CurrencyService::getStoredCurrency($product->price_currency_id);
            $item['cost'] = number_format($product->cost, 2) . ' ' . CurrencyService::getStoredCurrency($product->currency_id);
            $product_warehouse_data = product_warehouse::where('product_id', $product->id)
                ->where('deleted_at', '=', null)
                ->get();
            $total_qty = 0;
            foreach ($product_warehouse_data as $product_warehouse) {
                $total_qty += $product_warehouse->qte;
                $item['quantity'] = number_format($total_qty, 2);
            }

            $firstimage = explode(',', $product->image);
            $item['image'] = $firstimage[0];

            $data[] = $item;
        }

        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        $categories = Category::where('deleted_at', null)->get(['id', 'name']);
        $brands = Brand::where('deleted_at', null)->get(['id', 'name']);

        return response()->json([
            'warehouses' => $warehouses,
            'categories' => $categories,
            'brands' => $brands,
            'products' => $data,
            'totalRows' => $totalRows,
        ]);
    }

    //-------------- Store new  Product  ---------------\\

    public function store(ProductRequest $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Product::class);
        try {
  
            \DB::transaction(function () use ($request) {
                
                $validated = $request->validated();

                $Product = new Product;
    
                foreach ($validated as $key => $value) {
                    if($key != 'variants' && $key != 'comboProducts' && $key != 'images') {
                        $Product->$key = $value;
                    }
                }

                if ($request['images']) {
                    $files = $request['images'];
                    foreach ($files as $file) {
                        $fileData = ImageResize::createFromString(base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $file['path'])));
                        $fileData->resize(200, 200);
                        $name = rand(11111111, 99999999) . $file['name'];
                        $path = public_path() . '/images/products/';
                        $success = file_put_contents($path . $name, $fileData);
                        $images[] = $name;
                    }
                    $filename = implode(",", $images);
                } else {
                    $filename = 'no-image.png';
                }

                $Product->image = $filename;

                // dd($Product);
                $Product->save();

                if ($request['type_product'] == 'variant') {
                    $variants = json_decode($request['variants'], true);

                    foreach ($variants as $variant) {
                        $Product_variants_data[] = [
                            'code' => $variant['code'],
                            'product_id' => $Product->id,
                            'name' => $variant['text'],
                            'price' => $variant['price'],
                            'cost' => $variant['cost'],
                            'currency_id' => $variant['currency_id'],
                            'price_currency_id' => $variant['price_currency_id'],

                        ];
                    }
                    ProductVariant::insert($Product_variants_data);
                }

                if($validated['type_product'] == 'combo') {

                    /// Create Combo Product Items.
                    $comboProducts = json_decode($validated['comboProducts'], true);

                    foreach ($comboProducts as &$comboProduct) {
                      
                        ComboProductItem::updateOrCreate(
                            [
                                'combo_product_id' => $Product->id,
                                'product_id' => $comboProduct['product_id']
                            ],
                            [
                                'quantity' => $comboProduct['quantity'],
                                'cost_percentage'   => $comboProduct['cost_percentage'],
                                'price_percentage'  => $comboProduct['price_percentage'],
                            ]
                        );
                    }
                    
                } 

                $warehouses = Warehouse::where('deleted_at', null)->pluck('id')->toArray();

                if ($warehouses) {
                    $Product_variants = ProductVariant::where('product_id', $Product->id) ->where('deleted_at', null) ->get();
                    $product_warehouse = []; // Initialize the array
                    foreach ($warehouses as $warehouse) {
                        if ($request['type_product'] == 'variant') {

                            foreach ($Product_variants as $product_variant) {

                                $product_warehouse[] = [
                                    'product_id' => $Product->id,
                                    'warehouse_id' => $warehouse,
                                    'product_variant_id' => $product_variant->id,
                                ];
                            }
                        }
                        else {
                            $product_warehouse[] = [
                                'product_id' => $Product->id,
                                'warehouse_id' => $warehouse,
                                'product_variant_id' => null,
                            ];
                        }
                        
                    }
                    product_warehouse::insert($product_warehouse);

                }
            }, 10);

            return response()->json(['success' => true]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422,
                'msg' => 'error',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    //-------------- Update Product  ---------------\\
    //-----------------------------------------------\\

    public function update(ProductRequest $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Product::class);

        try {
            
            \DB::transaction(function () use ($request, $id) {

                $validated = $request->validated();

                $Product = Product::where('id', $id) ->where('deleted_at', '=', null) ->first();

                /** -----------------------------------------------------------------------------
                 * Check If the new current is not as previous currency then update the average cost
                 * ---------------------------------------------------------------------------------*/
                if($Product->currency_id != $request->currency_id)
                {
                    $validated['net_cost_in_base_currency'] = CurrencyService::convertToBaseCurrency(
                        $validated['cost'], 
                        $validated['currency_id']
                    );
                    $validated['averageCost'] = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                        $Product->averageCost,
                        $Product->currency_id,
                        $validated['currency_id']
                    );
                    $validated['moving_avg_cost'] = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                        $Product->moving_avg_cost,
                        $Product->currency_id,
                        $validated['currency_id']
                    );
                }

                if ($Product->price_currency_id != $request->price_currency_id)
                {
                    $validated['net_price_in_base_currency'] = CurrencyService::convertToBaseCurrency(
                        $validated['price'], 
                        $validated['price_currency_id']
                    );
                }

                foreach ($validated as $key => $value) {
                    if($key != 'variants' && $key != 'comboProducts' && $key != 'images') {
                        $Product->$key = $value;
                    }
                }

                $warehouses = Warehouse::where('deleted_at', null)->pluck('id')->toArray();

                // Handle product variants
                $oldVariants = ProductVariant::where('product_id', $id)->where('deleted_at', null)->get();
                $variants = json_decode($request['variants'], true);
                // For variants if old variant is deleted remove the old variant and add new variant

                if ($request['type_product'] == 'variant') {
                    $oldVariantIds = $oldVariants->pluck('id')->toArray();
                    $newVariantIds = array_column($variants, 'id');

                    // Mark old variants as deleted if they are not in the new variants
                    foreach ($oldVariants as $oldVariant) {
                        if (!in_array($oldVariant->id, $newVariantIds)) {
                            $oldVariant->deleted_at = Carbon::now();
                            $oldVariant->save();

                            product_warehouse::where('product_variant_id', $oldVariant->id)
                                ->update(['deleted_at' => Carbon::now()]);
                        }
                    }

                    foreach($variants as $variant){
                        // if new variant id exist in the old variant then update the record else create new record

                        if(in_array($variant['id'],$oldVariantIds)){
                            ProductVariant::where('id', $variant['id'])->update([
                                'product_id' => $id,
                                'name' => $variant['text'],
                                'price' => $variant['price'],
                                'code' => $variant['code'],
                                'cost' => $variant['cost'],
                                'currency_id' => $variant['currency_id'],
                                'price_currency_id' => $variant['price_currency_id'],
                                'qty' => $variant['qty'] ?? 0.00,
                            ]);

                            product_warehouse::where('product_id', $id)
                                ->where('product_variant_id', $variant['id'])
                                ->update(['product_variant_id' => $variant['id']]);
                        }

                        else {
                            $newVariant = new ProductVariant;
                            $newVariant->product_id = $id;
                            $newVariant->name = $variant['text'];
                            $newVariant->price = $variant['price'];
                            $newVariant->cost = $variant['cost'];
                            $newVariant->code = $variant['code'];
                            $newVariant->currency_id = $variant['currency_id'];
                            $newVariant->price_currency_id = $variant['price_currency_id'];
                            $newVariant->qty = $variant['qty'] ?? 0.00;
                            $newVariant->save();

                            if ($warehouses) {
                                foreach ($warehouses as $warehouse) {
                                    product_warehouse::updateOrCreate(
                                        [
                                            'product_id' => $id,
                                            'warehouse_id' => $warehouse,
                                            'product_variant_id' => $newVariant->id,
                                        ],
                                        ['qte' => $variant['qty'] ?? 0.00]
                                    );
                                }
                            }
                        }
                    }
                }
            
                
                // UPDATE COMBO PRODUCT SECTION
                if($request['type_product'] == 'combo'){
                    $oldComboProducts = ComboProductItem::where('combo_product_id', $id)->get();
                    $oldComboProductIds = $oldComboProducts->pluck('product_id')->toArray();

                    $comboProducts = json_decode($validated['comboProducts'], true);

                    // dd($comboProducts);
                
                    $newComboProductIds = array_column($comboProducts, 'product_id');

                    // Remove old combo products that are not in the new list
                    foreach ($oldComboProducts as $oldComboProduct) {
                        if (!in_array($oldComboProduct->product_id, $newComboProductIds)) {

                            ComboProductItem::where('product_id', $oldComboProduct->product_id)
                            ->where('combo_product_id', $oldComboProduct->combo_product_id)
                            ->delete();
                        }
                    }


                    // Add or update new combo products
                    foreach ($comboProducts as $comboProduct) {

              
                        // First check if the record exit or not 
                        $existingRecords = ComboProductItem::where('combo_product_id',$id)->where('product_id',$comboProduct['product_id'])->first();

                        if($existingRecords)
                        {
                            // Update the existing record
                            ComboProductItem::where('combo_product_id', $id)
                            ->where('product_id', $comboProduct['product_id'])
                            ->update([
                                'quantity' => $comboProduct['quantity'],
                                'cost_percentage' => $comboProduct['cost_percentage'],
                                'price_percentage' => $comboProduct['price_percentage'],
                            ]);
                           
                        }
                        else 
                        {
                            // Create the combo product Items
                            ComboProductItem::create([
                                'combo_product_id' => $id,
                                'product_id' => $comboProduct['product_id'],
                                'quantity' => $comboProduct['quantity'],
                                'cost_percentage' => $comboProduct['cost_percentage'],
                                'price_percentage' => $comboProduct['price_percentage'],
                               ]
                            );
                        }

                    }
                }


                // Handle product image
                if ($request['images'] === null) {
                    if ($Product->image !== null) {
                        foreach (explode(',', $Product->image) as $img) {
                            $pathIMG = public_path() . '/images/products/' . $img;
                            if (file_exists($pathIMG) && $img != 'no-image.png') {
                                @unlink($pathIMG);
                            }
                        }
                    }
                    $filename = 'no-image.png';
                } else {
                    if ($Product->image !== null) {
                        foreach (explode(',', $Product->image) as $img) {
                            $pathIMG = public_path() . '/images/products/' . $img;
                            if (file_exists($pathIMG) && $img != 'no-image.png') {
                                @unlink($pathIMG);
                            }
                        }
                    }
                    $files = $request['images'];
                    $images = [];
                    foreach ($files as $file) {
                        try {
                            // Decode the base64 string and validate it
                            $decodedImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $file['path']), true);
                            if ($decodedImage === false) {
                                throw new Exception("Invalid base64 image data.");
                            }
                    
                            // Create an image object from the decoded string
                            $fileData = ImageResize::createFromString($decodedImage);

                            // Resize the image
                            $fileData->resize(200, 200);
                    
                            // Generate a unique name for the image
                            $name = rand(11111111, 99999999) . $file['name'];
                            $path = public_path() . '/images/products/';
                    
                            // Ensure the directory exists
                            if (!file_exists($path)) {
                                mkdir($path, 0755, true);
                            }
                    
                            // Save the image to the specified path
                            $success = file_put_contents($path . $name, $fileData);
                            if ($success === false) {
                                throw new Exception("Failed to save the image.");
                            }
                    
                            // Add the image name to the array
                            $images[] = $name;
                        } catch (Exception $e) {
                            // Log the error and continue with the next image
                            \Log::error("Image upload error: " . $e->getMessage());
                        }
                    }
                    $filename = implode(",", $images);
                }

                $Product->image = $filename;
                $Product->save();

            }, 10);

            return response()->json(['success' => true]);
        } catch (ValidationException $e) {
            return response()->json([ 'status' => 422, 'msg' => 'error', 'errors' => $e->errors(), ], 422);
        }
    }


    //-----------------------------------------------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Product::class);

        \DB::transaction(function () use ($id) {

            $Product = Product::findOrFail($id);
            $Product->deleted_at = Carbon::now();
            $Product->save();

            foreach (explode(',', $Product->image) as $img) {
                $pathIMG = public_path() . '/images/products/' . $img;
                if (file_exists($pathIMG)) {
                    if ($img != 'no-image.png') {
                        @unlink($pathIMG);
                    }
                }
            }

            // Delete Product warehouse
            product_warehouse::where('product_id', $id)->update([ 'deleted_at' => Carbon::now(), ]);

            // Delete product variants
            ProductVariant::where('product_id', $id)->update([ 'deleted_at' => Carbon::now(), ]);

            // Delete combo product items
            ComboProductItem::where('combo_product_id',$id)->delete();


        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Product::class);

        \DB::transaction(function () use ($request) {
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $product_id) {

                $Product = Product::findOrFail($product_id);
                $Product->deleted_at = Carbon::now();
                $Product->save();

                foreach (explode(',', $Product->image) as $img) {
                    $pathIMG = public_path() . '/images/products/' . $img;
                    if (file_exists($pathIMG)) {
                        if ($img != 'no-image.png') {
                            @unlink($pathIMG);
                        }
                    }
                }


                product_warehouse::where('product_id', $product_id)->update([
                    'deleted_at' => Carbon::now(),
                ]);

                ProductVariant::where('product_id', $product_id)->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }
        }, 10);

        return response()->json(['success' => true]);
    }
    //--------------  Show Product Details ---------------\\

    public function Get_Products_Details(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'view', Product::class);

        $Product = Product::where('deleted_at', '=', null)->findOrFail($id);
        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        $item['id'] = $Product->id;
        $item['code'] = $Product->code;
        $item['type_product'] = $Product->type_product;
        $item['Type_barcode'] = $Product->Type_barcode;
        $item['name'] = $Product->name;
        $item['generic_name'] = $Product->generic_name;
        $item['location'] = $Product->location;
        $item['manufacture_date'] = $Product->manufacture_date;
        $item['note'] = $Product->note;
        $item['is_expire_date'] = $Product->is_expire_date;
        $item['expiry_date'] = $Product->expiry_date;

        $item['is_batch_no_set'] = $Product->is_batch_no_set;
        $item['batch_no'] = $Product->batch_no;

        $item['category'] = $Product['category']->name;
        $item['brand'] = $Product['brand'] ? $Product['brand']->name : 'N/D';
        $item['unit'] = $Product['unit']->ShortName;
        $item['price'] = CurrencyService::getStoredCurrency($Product->price_currency_id) . ' ' . number_format($Product->price, 2);
        $item['cost'] = CurrencyService::getStoredCurrency($Product->currency_id) . ' ' . number_format($Product->cost, 2);
        // $item['currency'] =  CurrencyService::getStoredCurrency($Product->currency_id);

        $item['stock_alert'] = $Product->stock_alert;
        $item['taxe'] = $Product->TaxNet;
        $item['tax_method'] = $Product->tax_method == '1' ? 'Exclusive' : 'Inclusive';

        if ($Product->type_product == 'variant') {
            $item['is_variant'] = 'yes';

            // Fetch product variants
            $productsVariants = ProductVariant::where('product_id', $id)
                ->where('deleted_at', null)
                ->get();

            foreach ($productsVariants as $variant) {
                $price_currency = $variant->price_currency_id;
                $currency = $variant->currency_id;

                $currencies = Currency::all();
                $filteredCurrency = array_filter($currencies->toArray(), function ($curr) use ($currency) {
                    return $curr['id'] == $currency;
                });

                $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($price_currency) {
                    return $currency['id'] == $price_currency;
                });

                $price_currency = Currency::where('id', $variant->price_currency_id)->first();
                $currency = Currency::where('id', $variant->currency_id)->first();
                $item['ProductVariant'][] = [
                    'name' => $variant->name,
                    'price' => number_format($variant->price, 2),
                    'cost' => number_format($variant->cost, 2),
                    'price_currency' => $price_currency,
                    'currency' => $currency,
                    'price_currency_id' => $variant->price_currency_id,
                    'currency_id' => $variant->currency_id,
                    'currentIndex' => key($filteredCurrency),
                    'currentIndexPrice' => key($filteredCurrencyPrice),
                ];

                foreach ($warehouses as $warehouse) {
                    $product_warehouse = DB::table('product_warehouse')
                        ->where('product_id', $id)
                        ->where('deleted_at', '=', null)
                        ->where('warehouse_id', $warehouse->id)
                        ->where('product_variant_id', $variant->id)
                        ->select(DB::raw('SUM(product_warehouse.qte) AS sum'))
                        ->first();
                    $war_var['mag'] = $warehouse->name;
                    $war_var['variant'] = $variant->name;
                    $war_var['qte'] = number_format($product_warehouse->sum, 2);
                    $war_var['price'] = number_format($variant->price, 2); // Add price here
                    $war_var['cost'] = number_format($variant->cost, 2);   // Add cost here
                    $war_var['price_currency_id'] = $variant->price_currency_id; // Add currency details
                    $war_var['currency_id'] = $variant->currency_id;

                    $item['CountQTY_variants'][] = $war_var;
                }
            }
        } else {
            $item['is_variant'] = 'no';
            $item['CountQTY_variants'] = [];
        }

        if ($Product->type_product == 'combo') {
            
            $item['comboProducts']  = Product::join((new ComboProductItem())->getTable(), 'products.id', '=', (new ComboProductItem())->getTable() . '.product_id')
                ->where('combo_product_items.combo_product_id', $id)
                ->where('products.deleted_at', null)
                ->get(['products.id as product_id', 'products.name', 
                'products.code', 'combo_product_items.quantity', 
                'combo_product_items.cost_percentage',
                'combo_product_items.price_percentage'])->toArray();
        }


        foreach ($warehouses as $warehouse) {
            $product_warehouse_data = DB::table('product_warehouse')
                ->where('deleted_at', '=', null)
                ->where('product_id', $id)
                ->where('warehouse_id', $warehouse->id)
                ->select(DB::raw('SUM(product_warehouse.qte) AS sum'))
                ->first();

            $war['mag'] = $warehouse->name;
            $war['qte'] = $product_warehouse_data->sum;
            $item['CountQTY'][] = $war;
        }

        if ($Product->image != '') {
            foreach (explode(',', $Product->image) as $img) {
                $item['images'][] = $img;
            }
        }

        $data[] = $item;

        return response()->json($data[0]);
    }

    //------------ Get products By Warehouse -----------------\\
    //!original 
    public function Products_by_Warehouse(request $request, $id)
    {
        $data = [];

        $isPurchase = filter_var($request->query('isPurchase', false), FILTER_VALIDATE_BOOLEAN);
        $isTransfer = filter_var($request->query('isTransfer', false), FILTER_VALIDATE_BOOLEAN);
        $isAdjustment = filter_var($request->query('isAdjustment', false), FILTER_VALIDATE_BOOLEAN);

        $product_warehouse_data = product_warehouse::with('warehouse', 'product', 'product.brand','product.category', 'productVariant')

            ->where(function ($query) use ($request, $id) {
                return $query->where('warehouse_id', $id)
                    ->where('deleted_at', '=', null)
                    ->where(function ($query) use ($request) {
                        return $query->whereHas('product', function ($q) use ($request) {
                            if ($request->is_sale == '1') {
                                $q->where('not_selling', '=', 0);
                            }
                        });
                    })
                    ->where(function ($query) use ($request) {
                        if ($request->stock == '1') {
                            return $query;
                        }
                    });
            })->get();

        foreach ($product_warehouse_data as $product_warehouse) {



            if (($isPurchase || $isTransfer || $isAdjustment) && $product_warehouse['product']->type_product == 'service') {
                continue;

            } else {



                $item['qte'] = $product_warehouse->qte;

                // Check if the product has a variant
                if ($product_warehouse->product_variant_id) {
                    $variant = ProductVariant::where('id', $product_warehouse->product_variant_id)->first();
                    $item['product_variant_id'] = $product_warehouse->product_variant_id;
                    // $item['code'] = $product_warehouse['productVariant']->name . '-' . $product_warehouse['product']->code;
                    $item['Variant'] = $product_warehouse['productVariant']->name;
                    $item['code'] = $product_warehouse['productVariant']->code;
                    $item['barcode'] = $product_warehouse['productVariant']->code;
                    $item['price'] = number_format($variant->price, 2);  // Use variant price
                    $item['name'] = $product_warehouse['product']->name . '-' . $product_warehouse['productVariant']->name;
                    $base_price = $variant->price;
                } else {

                    $item['product_variant_id'] = null;
                    $item['Variant'] = null;
                    $item['name'] = $product_warehouse['product']->name;
                    $item['code'] = $product_warehouse['product']->code;
                    $item['price'] = number_format($product_warehouse['product']->price, 2);  // Use product price
                    $base_price = $product_warehouse['product']->price;
                    $item['barcode'] = $product_warehouse['product']->code;
                }
                info($product_warehouse['product']);
                $item['warehouse_id'] = $id;
                $item['brand'] = $product_warehouse->product->brand->name ?? '';
                $item['category'] = $product_warehouse->product->category->name ?? '';
                
                $item['is_service'] = false;
                $item['id'] = $product_warehouse->product_id;
                
                $item['warehouse_name'] = $product_warehouse['warehouse']->name;
                
                $item['Type_barcode'] = $product_warehouse['product']->Type_barcode;
                $firstimage = explode(',', $product_warehouse['product']->image);
                $item['image'] = $firstimage[0];


                if (is_object($product_warehouse['product']['unitSale']) && isset($product_warehouse['product']['unitSale']->operator)) {

                    if ($product_warehouse['product']['unitSale']->operator == '/') {
                        $item['qte_sale'] = $product_warehouse->qte * $product_warehouse['product']['unitSale']->operator_value;
                        $price = $base_price / $product_warehouse['product']['unitSale']->operator_value;
                    } else {
                        $item['qte_sale'] = $product_warehouse->qte / $product_warehouse['product']['unitSale']->operator_value;
                        $price = $base_price * $product_warehouse['product']['unitSale']->operator_value;
                    }

                    $item['unitSale'] = $product_warehouse['product']['unitSale']->ShortName;
                }
                if (is_object($product_warehouse['product']['unitPurchase']) && isset($product_warehouse['product']['unitPurchase']->operator)) {


                    if ($product_warehouse['product']['unitPurchase']->operator == '/') {
                        $item['qte_purchase'] = round($product_warehouse->qte * $product_warehouse['product']['unitPurchase']->operator_value, 5);
                    } else {
                        $item['qte_purchase'] = round($product_warehouse->qte / $product_warehouse['product']['unitPurchase']->operator_value, 5);
                    }

                    $item['unitPurchase'] = $product_warehouse['product']['unitPurchase']->ShortName;
                }




                // Tax calculations
                if ($product_warehouse['product']->TaxNet !== 0.0) {
                    // Exclusive tax
                    if ($product_warehouse['product']->tax_method == '1') {
                        $tax_price = $price * $product_warehouse['product']->TaxNet / 100;
                        $item['Net_price'] = $price + $tax_price;
                    } else { // Inclusive tax
                        $item['Net_price'] = $price;
                    }
                } else {

                    $item['Net_price'] = $price;
                }

                $item['currency'] = CurrencyService::getStoredCurrency($product_warehouse['product']->currency_id);
                $item['price_currency'] = CurrencyService::getStoredCurrency($product_warehouse['product']->price_currency_id);
            }
            $data[] = $item;
        }


        return response()->json(['data' => $data]);
    }



    //original show method 
    public function show(Request $request, $id)
    {
        $variant_id = $request->query('variant_id');
        $unit_id = Product::where('id', $id)->first()->unit_id;

        $units = Unit::where('id', '=', $unit_id)->orWhere('base_unit', '=', $unit_id)->get();
        $relatedUnits = [];

        foreach ($units as $unit) {
            $data = [
                'id' => $unit->id,
                'unit_name' => $unit->name,
                'base_unit' => $unit->base_unit,
                'operator' => $unit->operator,
                'operator_value' => $unit->operator_value,
            ];

            $relatedUnits[] = $data;
        }

        $setting = Setting::first();

        // Convert the array to an array of objects
        $item['units'] = json_decode(json_encode($relatedUnits));

        $Product_data = Product::with('unit')->where('id', $id)->where('deleted_at', '=', null)->first();

        $data = [];

        $item['id'] = $Product_data['id'];
        $item['name'] = $Product_data['name'];
        $item['location'] = $Product_data['location'];


        $item['generic_name'] = $Product_data['generic_name'];

        $item['currentLocale'] = 'en';
        $item['Type_barcode'] = $Product_data['Type_barcode'];
        $item['type_product'] = $Product_data['type_product'];
        $item['unit_id'] = $Product_data['unit']->id ?? 'N/A';
        $item['unit'] = $Product_data['unit']->ShortName ?? 'N/A';
        $item['purchase_unit_id'] = $Product_data['unitPurchase']->id ?? 'N/A';
        $item['unitPurchase'] = $Product_data['unitPurchase']->ShortName ?? 'N/A';
        $item['sale_unit_id'] = $Product_data['unitSale']->id ?? 'N/A';
        $item['unitSale'] = $Product_data['unitSale']->ShortName ?? 'N/A';
        $item['tax_method'] = $Product_data['tax_method'];
  
        $item['tax_percent'] = $Product_data['TaxNet'];
        $item['is_unique_product_identifier_set'] = $Product_data['is_unique_product_identifier_set'];

       
        $item['is_manufacture_date'] = $Product_data['is_manufacture_date'];
        $item['manufacture_date'] = $Product_data['manufacture_date'];

        $item['is_expire_date'] = $Product_data['is_expire_date'];
        $item['expiry_date'] = $Product_data['expiry_date'];

        $item['is_batch_no_set'] = $Product_data['is_batch_no_set'];
        $item['batch_no'] = $Product_data['batch_no'];

        $item['generic_name'] = $Product_data['generic_name'];
        $item['not_selling'] = $Product_data['not_selling'];
        $item['rent_amount'] = 1;
        $item['is_service'] = false;
        $item['currency_id'] = $Product_data['currency_id'];

        $item['price'] = $Product_data['price'];
        $item['price_currency_id'] = $Product_data['price_currency_id'];

        $currencies = Currency::whereNull('deleted_at')->get();
        $product_data_currency = $Product_data['currency_id'];
        $product_data_price_currency = $Product_data['price_currency_id'];

        $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($product_data_currency) {
            return $currency['id'] == $product_data_currency;
        });
        $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($product_data_price_currency) {
            return $currency['id'] == $product_data_price_currency;
        });


        $item['currentIndex'] = key($filteredCurrency);
        $item['currentIndexPrice'] = key($filteredCurrencyPrice);

        if ($Product_data['type_product'] !== 'service') {


            $item['stock'] = product_warehouse::where('product_id', $id)
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    $query->where('warehouse_id', $warehouseId);
                })
                ->when(isset($request->variant_id), function ($query, $variantId) {
                    $query->where('product_variant_id', $variantId);
                })->sum('qte');
            $item['fix_stock'] = product_warehouse::where('product_id', $id)
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    $query->where('warehouse_id', $warehouseId);
                })
                ->when($request->variant_id, function ($query, $variantId) {
                    $query->where('product_variant_id', $variantId);
                })->sum('qte');





            if ($Product_data['unitSale']->operator == '/') {
                $price = $Product_data['price'] / $Product_data['unitSale']->operator_value;
            } else {
                $price = $Product_data['price'] * $Product_data['unitSale']->operator_value;
            }


            if ($Product_data['unitPurchase']->operator == '/') {
                $cost = $Product_data['cost'] / $Product_data['unitPurchase']->operator_value;
            } else {
                $cost = $Product_data['cost'] * $Product_data['unitPurchase']->operator_value;
            }
        }

        if ($Product_data['type_product'] == 'service') {
            $price = $Product_data['price'];
            $cost = 0;
            $item['stock'] = 0;
            $item['is_service'] = true;
            $item['fix_stock'] = 0;
        }



        $item['Unit_cost'] = $cost;
        $item['fix_cost'] = $Product_data['cost'];
        $item['Unit_price'] =
            $price;
        $item['fix_price'] =
            $Product_data['price'];

        if ($Product_data->TaxNet !== 0.0) {
            if ($Product_data['tax_method'] == '1') {
                $tax_price = $price * $Product_data['TaxNet'] / 100;
                $tax_cost = $cost * $Product_data['TaxNet'] / 100;

                $item['Total_cost'] = $cost + $tax_cost;
                $item['Total_price'] = $price + $tax_price;
                $item['Net_cost'] = $cost;
                $item['Net_price'] = $price;
                $item['tax_price'] = $tax_price;
                $item['tax_cost'] = $tax_cost;

                // Inxclusive
            } else {
                $item['Total_cost'] = $cost;
                $item['Total_price'] = $price;
                $item['Net_cost'] = $cost / (($Product_data['TaxNet'] / 100) + 1);
                $item['Net_price'] = $price / (($Product_data['TaxNet'] / 100) + 1);
                $item['tax_cost'] = $item['Total_cost'] - $item['Net_cost'];
                $item['tax_price'] = $item['Total_price'] - $item['Net_price'];
            }
        } else {
            $item['Total_cost'] = $cost;
            $item['Total_price'] = $price;
            $item['Net_cost'] = $cost;
            $item['Net_price'] = $price;
            $item['tax_price'] = 0;
            $item['tax_cost'] = 0;
        }
        $item['Total_cost'] =  $item['Total_cost'];
        $item['Total_price'] = $item['Total_price'];
        $item['Net_cost'] =  $item['Net_cost'];
        $item['Net_price'] = $item['Net_price'];
        $item['tax_price'] =  $item['tax_price'];

        $item['tax_cost'] = $item['tax_cost'];

        $item['currencies'] = $currencies;
     
        // convert moving avg cost to price currency ID
        $convertedMovingAvgCost = CurrencyService::convertFromOneCurrencyToAnotherCurrency($Product_data['moving_avg_cost'], $Product_data['currency_id'], $Product_data['price_currency_id']);
        $item['average_cost']  = $convertedMovingAvgCost;

        if ($Product_data['type_product'] == 'variant') {
            $variant = ProductVariant::where('id', $variant_id)->first();
            $item['currency_id'] = $variant->currency_id;
            $item['price_currency_id'] = $variant->price_currency_id;
            $item['name'] = $Product_data['name'] . '-' . $variant->name;

            $currencies = Currency::whereNull('deleted_at')->get();
            $product_data_currency = $variant['currency_id'];
            $product_data_price_currency = $variant['price_currency_id'];
            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($product_data_currency) {
                return $currency['id'] == $product_data_currency;
            });
            $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($product_data_price_currency) {
                return $currency['id'] == $product_data_price_currency;
            });


            $item['currentIndex'] = key($filteredCurrency);
            $item['currentIndexPrice'] = key($filteredCurrencyPrice);
            $item['stock'] = product_warehouse::where('product_id', $id)
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    $query->where('warehouse_id', $warehouseId);
                })
                ->when(isset($variant_id), function ($query, $variantId) {
                    $query->where('product_variant_id', $variantId);
                })->sum('qte');
            $item['fix_stock'] = product_warehouse::where('product_id', $id)
                ->when($request->warehouse_id, function ($query, $warehouseId) {
                    $query->where('warehouse_id', $warehouseId);
                })
                ->when($variant_id, function ($query, $variantId) {
                    $query->where('product_variant_id', $variantId);
                })->sum('qte');


            if ($Product_data['unitSale']->operator == '/') {
                $price = $variant['price'] / $Product_data['unitSale']->operator_value;
            } else {
                $price = $variant['price'] * $Product_data['unitSale']->operator_value;
            }

            if ($Product_data['unitPurchase']->operator == '/') {
                $cost = $variant['cost'] / $Product_data['unitPurchase']->operator_value;
            } else {
                $cost = $variant['cost'] * $Product_data['unitPurchase']->operator_value;
            }



            $item['Unit_cost'] = $cost;
            $item['fix_cost'] = $variant['cost'];
            $item['Unit_price'] = $price;
            $item['fix_price'] = $variant['price'];


            if ($Product_data->TaxNet !== 0.0) {
                if ($Product_data['tax_method'] == '1') {
                    $tax_price = $price * $Product_data['TaxNet'] / 100;
                    $tax_cost = $cost * $Product_data['TaxNet'] / 100;

                    $item['Total_cost'] = number_format($cost + $tax_cost, 2);
                    $item['Total_price'] = number_format($price + $tax_price, 2);
                    $item['Net_cost'] = number_format($cost, 2);
                    $item['Net_price'] = number_format($price, 2);
                    $item['tax_price'] = number_format($tax_price, 2);
                    $item['tax_cost'] = number_format($tax_cost, 2);

                    // Inxclusive
                } else {
                    $item['Total_cost'] = number_format($cost, 2);
                    $item['Total_price'] = number_format($price, 2);
                    $item['Net_cost'] = $cost / (($Product_data['TaxNet'] / 100) + 1);
                    $item['Net_price'] = $price / (($Product_data['TaxNet'] / 100) + 1);
                    $item['tax_cost'] = $item['Total_cost'] - $item['Net_cost'];
                    $item['tax_price'] = $item['Total_price'] - $item['Net_price'];
                }
            } else {
                $item['Total_cost'] = number_format($cost, 2);
                $item['Total_price'] = number_format($price, 2);
                $item['Net_cost'] = number_format($cost, 2);
                $item['Net_price'] = number_format($price, 2);
                $item['tax_price'] = 0;
                $item['tax_cost'] = 0;
            }

            $item['average_cost'] = $Product_data['moving_avg_cost'];
            $item['is_expiryDate_set'] = $setting->is_expiryDate_set;
        }


        $data[] = $item;

        return response()->json($data[0]);
    }

    //--------------  Product Quantity Alerts ---------------\\

    public function Products_Alert(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'Stock_Alerts', Product::class);

        $product_data = product_warehouse::with('product', 'warehouse', 'productVariant')
            ->selectRaw('product_id,warehouse_id, product_variant_id, SUM(qte) as total_quantity')
            ->join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->groupBy('product_id', 'product_variant_id')
            ->whereNull('product_warehouse.deleted_at')
            ->get();

        $data = [];

        if ($product_data->isNotEmpty()) {
            foreach ($product_data as $product_info) {
                $product = $product_info->product;
                $stock_alert = $product->stock_alert;

                if ($product_info->total_quantity <= $stock_alert) {
                    $item = [];
                    if ($product_info->product_variant_id !== null) {
                        $item['code'] = $product_info->productVariant->name . '-' . $product->code;
                    } else {
                        $item['code'] = $product->code;
                    }
                    $item['quantity'] = $product_info->total_quantity;
                    $item['name'] = $product->name;
                    $item['warehouse'] = $product_info->warehouse->name;
                    $item['stock_alert'] = $stock_alert;
                    $data[] = $item;
                }
            }
        }

        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $collection = collect($data);
        $data_collection = $collection->slice($offSet, $perPage)->values();

        $products = new LengthAwarePaginator($data_collection, count($data), $perPage, Paginator::resolveCurrentPage(), ['path' => Paginator::resolveCurrentPath()]);

        // Get warehouses assigned to the user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::whereNull('deleted_at')->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::whereNull('deleted_at')->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        return response()->json([
            'products' => $products,
            'warehouses' => $warehouses,
        ]);
    }


    //---------------- Show Form Create Product ---------------\\

    public function create(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Product::class);

        $categories = Category::where('deleted_at', null)->get(['id', 'name']);
        $brands = Brand::where('deleted_at', null)->get(['id', 'name']);
        $units = Unit::where('deleted_at', null)->get();
        $defaultCurrency = Currency::where('default_currency', '=', true)->first();
        $currency = $defaultCurrency->code;
        $latestProduct = Product::latest('created_at')->first();
        $code = $latestProduct ? $latestProduct->code : '1000';
        $code =  ctype_digit($code) ? (int) $code + 1 : $this->generate_random_code('');


        // GET the last product unit id
        $lastProduct = Product::latest('id')->first();
        $lastUnitId = $lastProduct ? $lastProduct->unit_id : '';

        // Get Products for combo 
        $products = Product::where('deleted_at', null)
            ->where('type_product', '!=', 'service')
            ->where('type_product', '!=', 'variant')
            ->get(['id','code','name','type_product','code as barcode']);



        $currencies = Currency::whereNull('deleted_at')->get();
        $product_data_currency = $defaultCurrency->id;

        $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($product_data_currency) {
            return $currency['id'] == $product_data_currency;
        });

        $currentIndex = key($filteredCurrency);
        $setting = Setting::first();


        return response()->json([
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'units' => $units,
            'last_unit_id' => $lastUnitId,
            'currency' => $currency,
            'currency_id' => $defaultCurrency->id,
            'code' => $code,
            'is_expiryDate_set' => $setting->is_expiryDate_set,
            'is_manufactureDate_set' => $setting->is_manufactureDate_set,
            'is_batch_no_set' => $setting->is_batch_no_set,
            'is_unique_product_identifier_set' => $setting->is_unique_product_identifier_set,
            'currencies' => $currencies,
            'currentIndex' => $currentIndex
        ]);
    }

    //---------------- Show Elements Barcode ---------------\\

    public function Get_element_barcode(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'barcode', Product::class);

        //get warehouses assigned to user
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        return response()->json(['warehouses' => $warehouses]);
    }


    public function edit(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Product::class);
        $Product = Product::where('deleted_at', '=', null)->findOrFail($id);

        $Product->currency = CurrencyService::getStoredCurrency($Product->currency_id);
        $Product->price_currency = CurrencyService::getStoredCurrency($Product->price_currency_id);
        

        $currencies = Currency::whereNull('deleted_at')->get();
        $product_data_currency = $Product->currency_id;
        $product_data_price_currency = $Product->price_currency_id;

        $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($product_data_currency) {
            return $currency['id'] == $product_data_currency;
        });
        $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($product_data_price_currency) {
            return $currency['id'] == $product_data_price_currency;
        });


        $currentIndexCost = key($filteredCurrency);
        $currentIndexPrice = key($filteredCurrencyPrice);

        $Product->not_selling = $Product->not_selling ? true : false;

        $Product->is_unique_product_identifier_set = $Product->is_unique_product_identifier_set ? true : false;


        $productImages = [];
        if ($Product->image != '' && $Product->image != 'no-image.png') {
            foreach (explode(',', $Product->image) as $img) {
                $path = public_path() . '/images/products/' . $img;
                if (file_exists($path)) {
                    $itemImg['name'] = $img;
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $itemImg['path'] = 'data:image/' . $type . ';base64,' . base64_encode($data);

                    $productImages[] = $itemImg;
                }
            }
            $Product->images = $productImages;
        }


        $productVariants = [];
        if ($Product->type_product == 'variant') {

            $productsVariants = ProductVariant::where('product_id', $id) ->where('deleted_at', null) ->get();
            foreach ($productsVariants as $variant) {
                $currencies = Currency::all();
                $price_currency = $variant->price_currency_id;
                $currency = $variant->currency_id;
                $filteredCurrency = array_filter($currencies->toArray(), function ($curr) use ($currency) {
                    return $curr['id'] == $currency;
                });

                $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($price_currency) {
                    return $currency['id'] == $price_currency;
                });

                $qty = product_warehouse::where('product_variant_id', $variant->id)->value('qte');


                $price_currency = Currency::where('id', $variant->price_currency_id)->first();
                $currency = Currency::where('id', $variant->currency_id)->first();

                $variant_item['id'] = $variant->id;
                $variant_item['text'] = $variant->name;
                $variant_item['price'] = $variant->price;
                $variant_item['cost'] = $variant->cost;
                $variant_item['code'] = $variant->code;
                $variant_item['currency_id'] = $variant->currency_id;
                $variant_item['price_currency_id'] = $variant->price_currency_id;
                $variant_item['qty'] = $qty;
                $variant_item['currency'] = $currency;
                $variant_item['price_currency'] = $price_currency;
                $variant_item['product_id'] = $variant->product_id;
                $variant_item['currentIndexCost'] = key($filteredCurrency);
                $variant_item['currentIndexPrice'] = key($filteredCurrencyPrice);
               
                $productVariants[] = $variant_item;

               
            }
        } else {
            $Product->is_variant = false;
        }

        $Product->ProductVariant =  $productVariants;

        if ($Product->type_product == 'combo') {
            
            $Product->comboProducts  = Product::join((new ComboProductItem())->getTable(), 'products.id', '=', (new ComboProductItem())->getTable() . '.product_id')
                ->where('combo_product_items.combo_product_id', $id)
                ->where('products.deleted_at', null)
                ->get(['products.id as product_id', 'products.name', 
                'products.code', 'combo_product_items.quantity', 
                'combo_product_items.cost_percentage',
                'combo_product_items.price_percentage'])->toArray();
        }



        $data = $Product;
        // dd($data);

        $categories = Category::where('deleted_at', null)->get(['id', 'name']);
        $brands = Brand::where('deleted_at', null)->get(['id', 'name']);

                // Get Products for combo 
        $products = Product::where('deleted_at', null)
            ->where('type_product', '!=', 'service')
            ->where('type_product', '!=', 'variant')
            ->get(['id','code','name','type_product','code as barcode']);


        $product_units = Unit::where('id', $Product->unit_id)
            ->orWhere('base_unit', $Product->unit_id)
            ->where('deleted_at', null)
            ->get();

        // dd($subUnitIds);

        // The Unit is editable if only if the unit has not sub unit
        if (count($product_units) == 1) {
            $subUnitIds = Unit::whereNull('deleted_at')->whereNotNull('base_unit')->pluck('base_unit')->toArray();
            $units = Unit::whereNull('deleted_at')->whereNull('base_unit')->whereNotIn('id',$subUnitIds)->get();
        }
        else {
            $units = Unit::whereNull('deleted_at')->whereNull('base_unit')->get();
        }


        // dd($units->toArray());

        $setting = Setting::first();
        return response()->json([
            'products' => $products,
            'product' => $data,
            'categories' => $categories,
            'brands' => $brands,
            'units' => $units,
            'units_sub' => $product_units,
            'is_product_unit_editable' => count($product_units) == 1,
            'currencies' => $currencies,
            'currentIndexCost' => $currentIndexCost,
            'currentIndexPrice' => $currentIndexPrice,
            'currency_id' => $Product->currency_id,
            'price_currency_id' => $Product->price_currency_id,
            'is_expiryDate_set' => $setting->is_expiryDate_set,
            'is_manufactureDate_set' => $setting->is_manufactureDate_set,
            'is_batch_no_set' => $setting->is_batch_no_set,
            'is_unique_product_identifier_set' => $setting->is_unique_product_identifier_set,

        ]);
    }

    // import Products
    public function import_products(Request $request)
    {
        try {
            \DB::transaction(function () use ($request) {
                $file_upload = $request->file('products');
                $ext = pathinfo($file_upload->getClientOriginalName(), PATHINFO_EXTENSION);
                if ($ext != 'csv') {
                    return response()->json([
                        'msg' => 'must be in csv format',
                        'status' => false,
                    ]);
                } else {
                    $data = array();
                    $rowcount = 0;
                    if (($handle = fopen($file_upload, "r")) !== false) {

                        $max_line_length = defined('MAX_LINE_LENGTH') ? MAX_LINE_LENGTH : 10000;
                        $header = fgetcsv($handle, $max_line_length);
                        $header_colcount = count($header);
                        while (($row = fgetcsv($handle, $max_line_length)) !== false) {
                            $row_colcount = count($row);
                            if ($row_colcount == $header_colcount) {
                                $entry = array_combine($header, $row);
                                $data[] = $entry;
                            } else {
                                return null;
                            }
                            $rowcount++;
                        }
                        fclose($handle);
                    } else {
                        return null;
                    }


                    $warehouses = Warehouse::where('deleted_at', null)->pluck('id')->toArray();

                    // dd($data);
                    //-- Create New Product
                    foreach ($data as $key => $value) {
                        $category = Category::firstOrCreate(['name' => $value['category']]);
                        $category_id = $category->id;

                        $unit = Unit::where(['ShortName' => $value['unit']])
                            ->orWhere(['name' => $value['unit']])->first();
                        $unit_id = $unit->id;

                        if ($value['brand'] != 'N/A' && $value['brand'] != '') {
                            $brand = Brand::firstOrCreate(['name' => $value['brand']]);
                            $brand_id = $brand->id;
                        } else {
                            $brand_id = null;
                        }
                        $Product = new Product;
                        $Product->name = $value['name'] == '' ? null : $value['name'];
                        $Product->code = $value['code'] == '' ? '11111111' : $value['code'];
                        $Product->Type_barcode = 'CODE128';
                        $Product->price = $value['price'];
                        $Product->cost = $value['cost'];
                        $Product->category_id = $category_id;
                        $Product->brand_id = $brand_id;
                        $Product->TaxNet = 0;
                        $Product->tax_method = 1;
                        $Product->currency_id = 1;
                        $Product->price_currency_id = 1;
                        $Product->note = $value['note'] ? $value['note'] : '';
                        $Product->unit_id = $unit_id;
                        $Product->unit_sale_id = $unit_id;
                        $Product->unit_purchase_id = $unit_id;
                        $Product->stock_alert = $value['stock_alert'] ? $value['stock_alert'] : 0;
                        $Product->is_variant = 0;
                        $Product->image = 'no-image.png';
                        $Product->save();

                        if ($warehouses) {
                            foreach ($warehouses as $warehouse) {
                                $product_warehouse[] = [
                                    'product_id' => $Product->id,
                                    'warehouse_id' => $warehouse,
                                ];
                            }
                        }
                    }
                    if ($warehouses) {
                        product_warehouse::insert($product_warehouse);
                    }
                }
            }, 10);
            return response()->json([
                'status' => true,
            ], 200);
        } catch (ValidationException $e) {

            Log::debug($e->errors());
            return response()->json([
                'status' => false,
                'msg' => 'error',
                'errors' => $e->errors(),
            ]);
        }
    }


    public function generate_random_code($value_code = '')
    {
        if ($value_code == '') {
            $gen_code = substr(number_format(time() * mt_rand(), 0, '', ''), 0, 8);
            return $this->check_code_exist($gen_code);
        } else {
            return $this->check_code_exist($value_code);
        }
    }

    public function check_code_exist($code)
    {
        $check_code = Product::where('code', $code)->first();
        if ($check_code) {
            // If code already exists, generate a new one
            return $this->generate_random_code('');
        } else {
            return $code; // Return the unique code
        }
    }


    public function getIdentifierApi(Request $request)
    {

        $product_identifier = $request->query('identifier');
        $product_id = $request->query('product_id');
        $is_exist = $request->query('is_exist'); // May or may not be provided by the frontend

        // Validate required parameters
        if (!$product_identifier) {
            return response()->json(['error' => 'Identifier parameter is required'], 400);
        }
        if (!$product_id) {
            return response()->json(['error' => 'Product ID parameter is required'], 400);
        }
        // Build the query dynamically
        $query = ProductUniqueNumber::where('product_id', $product_id);

        if (!is_null($is_exist)) {
            $query->where('is_exist', filter_var($is_exist, FILTER_VALIDATE_BOOLEAN));
        }

        $identifiers = $query->where(function ($q) use ($product_identifier) {
            $q->where(function ($subQuery) use ($product_identifier) {
                // $subQuery->whereNotNull('custom_unique_number1');
                $subQuery->where('custom_unique_number1', 'like', '%' . $product_identifier . '%');
            })
                ->orWhere(function ($subQuery) use ($product_identifier) {
                    // $subQuery->whereNotNull('custom_unique_number2');
                    $subQuery->where('custom_unique_number2', 'like', '%' . $product_identifier . '%');
                })
                ->orWhere(function ($subQuery) use ($product_identifier) {
                    // $subQuery->whereNotNull('custom_unique_number3');
                    $subQuery->where('custom_unique_number3', 'like', '%' . $product_identifier . '%');
                });
        })
            ->select(['custom_unique_number1', 'custom_unique_number2', 'custom_unique_number3', 'id', 'product_id'])
            ->get();

        // Filter out null values from the results
        $filteredIdentifiers = $identifiers->map(function ($item) {
            return collect($item)->filter(); // Automatically removes null values
        });



        // Return the filtered results
        return response()->json($filteredIdentifiers);
    }

    public function IdentifierColumns()
    {


        $settings = Setting::first();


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
            'unique_product_identifiers' => $unique_product_identifiers,
        ]);
    }
}
