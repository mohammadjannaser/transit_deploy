<?php

namespace App\Http\Controllers;

use App\Models\SystemBill;
use App\Services\UserAccountWarehouseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $warehouse_id = $request->warehouse_id;
        $bill_images = SystemBill::where('warehouse_id', $warehouse_id)->get();

        $customTexts = [];
        for ($i = 1; $i <= 5; $i++) {
            $customTexts["custom_text{$i}"] = $bill_images[0]->{"custom_text{$i}"};
        }

        return response()->json(['bill_images' => $bill_images, 'custom_text' => $customTexts]);
    }

    public function store(Request $request)
    {
        if ($request->imagesID && $request->imagesID != 'null') {
            $system_bill = SystemBill::Find($request->imagesID);
        } else {
            $system_bill = new SystemBill();
        }


        if ($request->file('headerImage')) {
            // Remove existing header images
            // $headerImageDirectory = public_path('images/headers');
            // File::cleanDirectory($headerImageDirectory);

            $headerImage = $request->file('headerImage');
            $headerImageName = 'header_' . time() . '.' . $headerImage->getClientOriginalExtension();

            // Move the uploaded header image to the public folder with the modified name
            $headerImage->move(public_path('images/headers'), $headerImageName);



            // Now, $headerImageName contains the new filename, such as 'header_1627797645.jpg'
            $system_bill->header_image = $headerImageName;
        }

        if ($request->file('footerImage')) {
            // Remove existing footer images
            // $footerImageDirectory = public_path('images/footers');
            // File::cleanDirectory($footerImageDirectory);

            $footerImage = $request->file('footerImage');
            $footerImageName = 'footer_' . time() . '.' . $footerImage->getClientOriginalExtension();

            // Move the uploaded footer image to the public folder with the modified name
            $footerImage->move(public_path('images/footers'), $footerImageName);

            $system_bill->footer_image = $footerImageName;
        }

        $system_bill->save();
        return response()->json(['message' => 'Images uploaded and stored successfully.'], 200);
    }

    public function updateBill(Request $request)
    {
        $warehouse_id = $request->warehouse_id;

        if ($request->id && $request->id != 'null') {
            $system_bill = SystemBill::find($request->id);
        } else {
            $system_bill = new SystemBill();
            $system_bill->warehouse_id = $warehouse_id;
        }

        if ($request->bill_type == 1) {
            $system_bill->bill_type = 1;
        } else if ($request->bill_type == 2) {
            $system_bill->bill_type = 2;
        } else if ($request->bill_type == 4) {
            $system_bill->bill_type = 4;
        } else if ($request->bill_type == 5) {
            $system_bill->bill_type = 5;
        } else if ($request->bill_type == 3) {
            $system_bill->bill_type = 3;
        } else {
            $system_bill->bill_type = 0;
        }

        $texts = json_decode($request->texts, true);
        if (!empty($texts) && is_array($texts)) {
            foreach ($texts as $key => $value) {
                $system_bill->$key = $value;
            }
        }

        // Save the SystemBill
        $system_bill->save();

        return response()->json(['message' => 'Bill updated successfully.'], 200);
    }


    public function deleteBill(Request $request)
    {
        if ($request->id && $request->id != 'null') {
            $system_bill = SystemBill::where('warehouse_id', $request->warehouse_id)->first();
    
            if ($system_bill) {
                $headerImagePath = public_path('images/headers/' . $system_bill->header_image);
                $footerImagePath = public_path('images/footers/' . $system_bill->footer_image);
    
                if (File::exists($headerImagePath)) {
                    File::delete($headerImagePath);
                }
    
                if (File::exists($footerImagePath)) {
                    File::delete($footerImagePath);
                }
    
                $system_bill->header_image = null;
                $system_bill->footer_image = null;
                $system_bill->save();
    
                return response()->json(['message' => 'Bill images deleted successfully.'], 200);
            } else {
                return response()->json(['message' => 'Bill not found.'], 404);
            }
        } else {
            return response()->json(['message' => 'Invalid request.'], 400);
        }
    }
    
    public function getBillTypes()
    {
        return response()->json([
            ['label' => "بل خورد", 'value' => 0],
            ['label' => "بل رنگه", 'value' => 1],
            ['label' => "بل ساده انگلیسی", 'value' => 2],
            ['label' => "بل ساده فارسی", 'value' => 3],
            ['label' => "بل با جزیات", 'value' => 4],
            ['label' => "بل روشین", 'value' => 5],
        ]);
    }
}