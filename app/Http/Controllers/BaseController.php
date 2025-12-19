<?php
namespace App\Http\Controllers;

use DB;
use Config;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Warehouse;
use App\Models\UserWarehouse;
use Illuminate\Support\Facades\Log;
use \Nwidart\Modules\Facades\Module;
use App\Http\Controllers\Controller;

class BaseController extends Controller
{

    public function getCurrencySymbol($id)
    {
        return Currency::find($id)->symbol ?? null;
    }
    
    public function listRecord($request,$model,$filter = null, $withTables = null,$selectColumn = "*")
    {
        $requests    = $request->all();
        // dd($requests);
        $method      = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
        $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
        $orderColumn = $request->get('order_column') ?? 'id';
        $orderType   = $request->get('order_type') ?? 'desc';

        $withTables ? $model::with($withTables) : $model;

        // Her filter The Records
        $result = $model::where(function ($query) use ($requests, $filter) {
            foreach ($requests as $key => $value) {
                if ($filter != null && in_array($key, $filter) && $value != null && $value != '' && $value != 'null') {
                    if (is_array($value)) {
                        $query->whereIn($key, $value);
                    } else {
                        $query->where($key, 'like', '%' . $value . '%');
                    }
                }
                
            }
        })
        
        ->filter($request)
        ->select($selectColumn)
        ->orderBy($orderColumn, $orderType)->$method($methodValue);
        return $result;
    }

    public function storeRecord($request,$model)
    {
        $record =  $model::create($request->validated());
        $this->storeImage($request, $record);
        return $record;
    }

    public function updateRecord($request, $model, $id)
    {

        $record  = $model::findOrFail($id);
        $this->deleteImage($record);
        $record = tap($record)->update($request->validated());

        $this->storeImage($request, $record);
        return $record;

    }

    public function showRecord($model , $id)
    {
        return $model::findOrFail($id);
    }

    
    public function deleteRecord($model,$id)
    {
        $record  = $model::findOrFail($id);
        $result = $record->delete();
        $this->deleteImage($record);
        return response()->json(['success' => true,"message" => "Number of rows affected: " . $result], 200);
 
    }

    public function deleteRecords($model,$ids)
    {
        $result = $model::whereIn('id', $ids)->delete();   
        return response()->json(['success' => true,"message" => "is deleted " . $result], 200);
    }

    private function storeImage($request, $model)
    {
        if($model->images == null) return;
        foreach ($model->images as $image) {
            if ($request->hasFile($image)) {
                $imagePath = $request->file($image)->store(class_basename($model), 'public');
                $model->update([$image => $imagePath]);
            }
        }
    }

    private function deleteImage($model)
    {
        if($model->images == null) return;
        foreach ($model->images as $image) {
            if ($model[$image]) {
                Storage::disk('public')->delete($model[$image]);
                $model->update([$image => null]);
            }
        }
    }

    public function sendResponse($result,$msg){
        $response=[
            'success'=>true,
            'message'=>$msg,
        ];
        if(!empty($result)){
            $response['data']=$result;
        }
        return response()->json($response, 200);
    }

    public function sendError($error_msg, $error=null){
        $response=[
            'success'=>false,
            'message'=>$error_msg,
        ];
        if(isset($error)){
            $response['errors']= $error;
        }

        return response()->json($response, 400);
    }

    //    Set cookie
    public function setCookie($cookie_name, $cookie_value)
    {
        $domain = ($_SERVER['SERVER_NAME'] != 'localhost') ? $_SERVER['SERVER_NAME'] : '.'.$_SERVER['SERVER_NAME'];
        $this->destroyCookie($cookie_name);
        setcookie($cookie_name, $cookie_value, time() + 2147483647, '/', $domain); 
    }

    // Get cookie
    public function getCookie($cookie_name)
    {
        if (isset($_COOKIE[$cookie_name])) {
            return $_COOKIE[$cookie_name];
        } else {
            return false;
        }
    }
    // Has cookie
    public function hasCookie($cookie_name)
    {
        if (isset($_COOKIE[$cookie_name])) {
            return true;
        } else {
            return false;
        }
    }

    // Destroy cookie
    public function destroyCookie($cookie_name)
    {
        $domain = ($_SERVER['SERVER_NAME'] != 'localhost') ? $_SERVER['SERVER_NAME'] : '.'.$_SERVER['SERVER_NAME'];
        if (isset($_COOKIE[$cookie_name])) {
            unset($_COOKIE[$cookie_name]);
            setcookie($cookie_name, '', time() - 2147483647, '/',  $domain);

        }
    }

    // Clear cookie
    public function clearCookie()
    {
        $domain = ($_SERVER['SERVER_NAME'] != 'localhost') ? $_SERVER['SERVER_NAME'] : '.'.$_SERVER['SERVER_NAME'];
        if (isset($_COOKIE['Stocky_token'])) {
            unset($_COOKIE['Stocky_token']);
            setcookie('Stocky_token', '', time() - 2147483647, '/', $domain); // empty value and old timestamp
        }
    }

    // Set config mail
    public function Set_config_mail()
    {

        $server = DB::table('servers')->where('deleted_at', '=', null)->first();
        $settings = DB::table('settings')->where('deleted_at', '=', null)->first();
        if ($server && $settings) //checking if table is not empty
        {
            $config = array(
                'driver' => $server->mail_mailer,
                'host' => $server->host,
                'port' => $server->port,
                'from' => array('address' => $settings->email, 'name' => $server->sender_name),
                'encryption' => $server->encryption,
                'username' => $server->username,
                'password' => $server->password,
                'sendmail' => '/usr/sbin/sendmail -bs',
                'pretend' => false,
                'stream' => [
                    'ssl' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ],
            );
            Config::set('mail', $config);
        }
    }

    public static function get_Module_Info()
    {
        $allModules = Module::all();
        $allEnabledModules = Module::allEnabled();

        $ModulesInstalled = [];
        $ModulesEnabled = [];

        foreach($allModules as $key => $modules_name){
            $ModulesInstalled[] = $key;
        }

        foreach($allEnabledModules as $key => $modules_name){
            $ModulesEnabled[] = $key;
        }

        return [
            'ModulesInstalled' => $ModulesInstalled, 
            'ModulesEnabled' => $ModulesEnabled, 
        ];
    }

    public function getWarehousesData()
    {
        //get warehouses assigned to user
        $user_auth = auth()->user();
        
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name', 'is_branch']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name', 'is_branch']);
        }

     
        $defaultWarehouse = ''; // Default warehouse is not set
        foreach ($warehouses as $warehouse) {
            if ($warehouse->id == $user_auth->default_warehouse) {
                $defaultWarehouse = $user_auth->default_warehouse;
                break;
            }
        }

        // If default warehouse is not set, set the first warehouse as default
        if ($defaultWarehouse == '' && count($warehouses) > 0) {
            $defaultWarehouse = $warehouses[0]->id;
        }
        return [
            'warehouses' => $warehouses,
            'defaultWarehouse' => $defaultWarehouse,
        ];
    }

    public function getMoneyAccountData()
    {
                
        $user_auth = auth()->user();

        if ($user_auth->is_all_moneyAccounts) {
            $moneyAccounts = DB::table('money_accounts')
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id') // Assuming 'currencies' is the table for the 'currency' relationship
                ->get();
        } else {

            $moneyAccount_id = DB::table('money_account_user')->where('user_id', $user_auth->id)->pluck('money_account_id')->toArray();
            $moneyAccounts = DB::table('money_accounts')
                ->whereIn('money_accounts.id', $moneyAccount_id)
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id') // Assuming 'currencies' is the table for the 'currency' relationship
                ->get();
        }
        return $moneyAccounts;
    }


}
