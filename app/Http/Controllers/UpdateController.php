<?php

namespace App\Http\Controllers;

use Auth;
use App\Models\Role;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Permission;
use App\Models\SaleDetail;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Services\ProductService;
use App\Models\SaleReturnDetails;

use Illuminate\Support\Facades\DB;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\TestDbController;
use App\Models\ProductUniqueNumberOperation;

class UpdateController extends Controller
{

    public function setProductTotalCost(){
    }


    public function updateSaleDetailId(){

        try {
            $saleReturnDetails = SaleReturnDetails::select('id','product_id','sale_return_id')->get();
            foreach($saleReturnDetails as $saleReturnDetail){

                $saleId = SaleReturn::where('id', $saleReturnDetail->sale_return_id)->first()->sale_id;
                $sale_detail_id = SaleDetail::where('sale_id', $saleId)->where('product_id', $saleReturnDetail->product_id)->first()->id;

                // update sale detail id
                $saleReturnDetail->update(['sale_detail_id' => $sale_detail_id]);
            }
            return "success";
        }catch (\Throwable $th) {
            return "update sale detail id failed: " . $th->getMessage();
        }
        

    }

    public function setMovingAvgCost(){

        try {
            $products = Product::select('id','moving_avg_cost')->get();
            foreach($products as $product){
                $mac = ProductService::movingAvgCost($product->id);
                $product->update(['moving_avg_cost' => $mac]);
            }

            $variantProducst = ProductVariant::select('id','product_id','moving_avg_cost')->get();
            foreach($variantProducst as $product){
                $mac = ProductService::movingAvgCostVariant($product->product_id,$product->id);
                $product->update(['moving_avg_cost' => $mac]);
            }

            return "success";
        } catch (\Throwable $th) {
            return "faild" . $th;
        }
    }

    public function updateIdentifiers(){

        $idnetifierOperations = ProductUniqueNumberOperation::where('product_unique_number_id','!=',1)->get();

        foreach($idnetifierOperations as $operation){

            if($operation && $operation->product_unique_number_id){
                $number = ProductUniqueNumber::find($operation->product_unique_number_id);

                if($number){

                    $isEixst = 0;

                    switch ($operation->operation_type) {
                        case 'purchase':
                            $isEixst = 1;
                            break;
                        case 'sale':
                            $isEixst = 0;
                            break;
                        case 'saleReturn':
                            $isEixst = 1;
                            break;  
                        case 'purchaseReturn':
                            $isEixst = 0;
                            break;
                        case 'addIdentifiers':
                            $isEixst = 1;
                            break;
                        case 'subIdentifiers':
                            $isEixst = 0;
                            break;
                        case 'transfer':
                            $isEixst = 1;
                            break;
                        default:
                            // Handle other cases if needed
                            break;
                    }

                    $operation->update([
                        'custom_unique_number1' => $number->custom_unique_number1,
                        'custom_unique_number2' => $number->custom_unique_number2,
                        'custom_unique_number3' => $number->custom_unique_number3,
                        'warehouse_id'          => $number->warehouse_id,
                        'product_id'            => $number->product_id,
                        'product_variant_id'    => $number->product_variant_id,
                        'is_exist'              => $isEixst,
                    ]);
                }
            }
        
        }
        dd('success');


    }


    public function get_version_info(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'update', Setting::class);
        $version = $this->check();

        return response()->json($version);
    }


    /*
     * Return current version (as plain text).
     */
    public function getCurrentVersion()
    {
        // todo: env file version
        $version = File::get(base_path() . '/version.txt');
        return $version;
    }

    /*
     * Check if a new Update exist.
     */
    public function check()
    {
        $lastVersionInfo = $this->getLastVersion();
        if (version_compare($lastVersionInfo['version'], $this->getCurrentVersion(), ">"))
            return $lastVersionInfo['version'];

        return '';
    }



    public function viewStep1(Request $request)
    {
        $role = Auth::user()->roles()->first();
        $permission = Role::findOrFail($role->id)->inRole('setting_system');
        if ($permission) {
            return view('update.viewStep1');
        }
    }



    public function viewStep2()
    {
        return view('update.viewStep2');
    }

    public function lastStep(Request $request)
    {
        $role = Auth::user()->roles()->first();
        $permission = Role::findOrFail($role->id)->inRole('setting_system');

        if ($permission) {
            ini_set('max_execution_time', 600); //600 seconds = 10 minutes 

            try {

                Artisan::call('config:cache');
                Artisan::call('config:clear');

                Artisan::call('migrate --force');

                $role = Role::findOrFail(1);
                $role->permissions()->detach();

                $permissions = array(
                    0 => 'view_employee',
                    1 => 'add_employee',
                    2 => 'edit_employee',
                    3 => 'delete_employee',
                    4 => 'company',
                    5 => 'department',
                    6 => 'designation',
                    7 => 'office_shift',
                    8 => 'attendance',
                    9 => 'leave',
                    10 => 'holiday',
                    11 => 'Top_products',
                    12 => 'Top_customers',
                    13 => 'shipment',
                    14 => 'users_report',
                    15 => 'stock_report',
                    16 => 'sms_settings',
                    17 => 'pos_settings',
                    18 => 'payment_gateway',
                    19 => 'mail_settings',
                    20 => 'dashboard',
                    21 => 'pay_due',
                    22 => 'pay_sale_return_due',
                    23 => 'pay_supplier_due',
                    24 => 'pay_purchase_return_due',
                    25 => 'product_report',
                    26 => 'product_sales_report',
                    27 => 'product_purchases_report',
                    28 => 'view_group',
                    29 => 'add_group',
                    30 => 'edit_group',
                    31 => 'delete_group',
                    32 => 'product_expense_report',
                    33 => 'view_cost',
                    34 => 'view_price',
                    35 => 'view_supplier',
                    36 => 'view_invoice_profit',
                    37 => 'view_average_cost',
                    38 => 'view_dashboard_profit',
                    39 => 'view_product_sale_profit',
                    40 => 'user_settings',
                    41 => 'view_cargo',
                    42 => 'add_cargo',
                    43 => 'edit_cargo',
                    44 => 'delete_cargo',
                );

                foreach ($permissions as $permission_slug) {
                    $perm = Permission::firstOrCreate(['name' => $permission_slug]);
                }


                $permissions_data = Permission::pluck('id')->toArray();
                $role->permissions()->attach($permissions_data);

            } catch (\Exception $e) {

                return $e->getMessage();

                return 'Something went wrong';
            }

            return view('update.finishedUpdate');
        }
    }


    public function runCommands()
    {
        try {
            // Run Artisan commands
            Artisan::call('optimize:clear');
            Artisan::call('config:cache');

            // Optional: Pass success message to view
            $status = 'Commands executed successfully.';
        } catch (\Exception $e) {
            // Handle any potential errors
            $status = 'There was an error executing the commands: ' . $e->getMessage();
        }

        // Return the view with status
        return view('update.finishedUpdate', ['status' => $status]);
    }

}
