<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\utils\helpers;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;

class BrandsController extends Controller
{

    //------------ GET ALL Brands -----------\\

    public function index(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Brand::class);
        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $brands = Brand::whereNull('deleted_at',)->search($request->search);

        $totalRows = $brands->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $brands = $brands->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        $formattedBrands = $brands->map(function ($brand) {
            $description = $brand->description;
            if($description=='null'){
                $description='';
            }
            return [
                'id' => $brand->id,
                'name' => $brand->name,
                'description' => $description,
                'image' => $brand->image ?? null,
                'header_image' => $brand->header_image ?? null,
            ];
        });
        return response()->json([
            'brands' => $formattedBrands,
            'totalRows' => $totalRows,
        ]);

    }

    //---------------- STORE NEW Brand -------------\\

    public function store(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Brand::class);
    
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        try {
            $Brand = null; // Initialize $Brand
    
            \DB::transaction(function () use ($request, &$Brand) { // Pass $Brand by reference
                $filename = 'no-image.png';
                $header_filename = 'no-image.png';
    
                if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $image->getClientOriginalName());

                    $image_resize = Image::make($image->getRealPath());
                    $image_resize->resize(200, 200);
                    $image_resize->save(public_path('/images/brands/' . $filename));
                }
    
                if ($request->hasFile('header_image')) {
                    $header_image = $request->file('header_image');
                    $header_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $header_image->getClientOriginalName());
    
                    $header_image_ = Image::make($header_image->getRealPath());
                    $header_image_->save(public_path('/images/brands/' . $header_filename));
                }
    
                // Create brand
                $Brand = new Brand;
                $Brand->name = $request->input('name');
                $Brand->description = $request->input('description');
                $Brand->image = $filename;
                $Brand->header_image = $header_filename; // Assign the correct filename
                $Brand->save();
            });
    
            return response()->json([
                'success' => true,
                'message' => 'Brand created successfully.',
                'data' => $Brand,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create brand. ' . $e->getMessage(),
            ], 500);
        }
    }
   
    //---------------- UPDATE Brand -------------\\

    public function update(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Brand::class);
    
        // Validate input
        $request->validate([
            'name' => 'required|string|min:3|max:255',
           
        ]);
    
        \DB::transaction(function () use ($request, $id) {
            $Brand = Brand::findOrFail($id);
    
            $currentImage = $Brand->image;
            $currentHeaderImage = $Brand->header_image;
    
            $filename = $currentImage;
            $headerFilename = $currentHeaderImage;
    
            // Handle new image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = rand(11111111, 99999999) . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $image->getClientOriginalName());
    
                $image_resize = Image::make($image->getRealPath());
                $image_resize->resize(200, 200);
                $image_resize->save(public_path('/images/brands/' . $filename));
    
                // Delete old image
                if ($currentImage && $currentImage !== 'no-image.png') {
                    $oldImagePath = public_path('/images/brands/' . $currentImage);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
            }
    
            if ($request->hasFile('header_image')) {
                $headerImage = $request->file('header_image');
                $headerFilename = rand(11111111, 99999999) . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $headerImage->getClientOriginalName());
    
                $headerImageResize = Image::make($headerImage->getRealPath());
                // $headerImageResize->resize(200, 200); // Adjust dimensions if needed
                $headerImageResize->save(public_path('/images/brands/' . $headerFilename));
    
                // Delete old header image
                if ($currentHeaderImage && $currentHeaderImage !== 'no-image.png') {
                    $oldHeaderImagePath = public_path('/images/brands/' . $currentHeaderImage);
                    if (file_exists($oldHeaderImagePath)) {
                        @unlink($oldHeaderImagePath);
                    }
                }
            }
    
            // Remove images if flagged
            $removeBrandImage = filter_var($request->input('remove_brand_image'), FILTER_VALIDATE_BOOLEAN);
            $removeBrandHeaderImage = filter_var($request->input('remove_brand_header_image'), FILTER_VALIDATE_BOOLEAN);
    
            if ($removeBrandImage) {
                $filename = 'no-image.png';
                if ($currentImage && $currentImage !== 'no-image.png') {
                    $oldImagePath = public_path('/images/brands/' . $currentImage);
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
            }
    
            if ($removeBrandHeaderImage) {
                $headerFilename = 'no-image.png';
                if ($currentHeaderImage && $currentHeaderImage !== 'no-image.png') {
                    $oldHeaderImagePath = public_path('/images/brands/' . $currentHeaderImage);
                    if (file_exists($oldHeaderImagePath)) {
                        @unlink($oldHeaderImagePath);
                    }
                }
            }
    
            // Update brand
            $Brand->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'image' => $filename,
                'header_image' => $headerFilename,
            ]);
        });
    
        return response()->json(['success' => true, 'message' => 'Brand updated successfully.']);
    }
    

    //------------ Delete Brand -----------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Brand::class);

        Brand::whereId($id)->update([
            'deleted_at' => Carbon::now(),
        ]);
        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Brand::class);

        $selectedIds = $request->selectedIds;
        foreach ($selectedIds as $brand_id) {
            Brand::whereId($brand_id)->update([
                'deleted_at' => Carbon::now(),
            ]);
        }
        return response()->json(['success' => true]);

    }

}
