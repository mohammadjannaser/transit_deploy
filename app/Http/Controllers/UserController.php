<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Models\Group;
use App\Models\People;
use App\utils\helpers;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Transfer;
use App\Models\role_user;
use App\Models\Warehouse;
use App\Models\SystemBill;
use App\Models\MoneyAccount;
use Illuminate\Http\Request;
use App\Models\UserWarehouse;
use Illuminate\Validation\Rule;
use App\Models\CustomBillSetting;
use App\Models\product_warehouse;
use App\Models\CustomNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use App\Http\Requests\UpdateUserRequest;
use Intervention\Image\ImageManagerStatic as Image;

class UserController extends BaseController
{

    //------------- GET ALL USERS---------\\

    public function index(request $request)
    {

        $this->authorizeForUser($request->user('api'), 'view', User::class);
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $helpers = new helpers();
        $Role = Auth::user()->roles()->first();
        $ShowRecord = Role::findOrFail($Role->id)->inRole('record_view');

        $users = User::where(function ($query) use ($ShowRecord) {
            if (!$ShowRecord) {
                return $query->where('id', '=', Auth::user()->id);
            }
        })->search($request);

       
        $totalRows = $users->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $users = $users->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();


        $roles = Role::where('deleted_at', null)->get(['id', 'name']);
        $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        $moneyAccounts = MoneyAccount::where('deleted_at', '=', null)->get(['id', 'name']);

        return response()->json([
            'users' => $users,
            'roles' => $roles,
            'warehouses' => $warehouses,
            'moneyAccounts' => $moneyAccounts,
            'totalRows' => $totalRows,
        ]);
    }

    //------------- GET USER Auth ---------\\

    public function GetUserAuth(Request $request)
    {
        $helpers = new helpers();


        $user = Auth::user();
        $user['avatar'] = Auth::user()->avatar;
        $user['username'] = Auth::user()->username;
        $user['currency'] = $helpers->Get_Currency();

        $user['logo'] = Setting::first()->logo;
       
        $user['footer'] = Setting::first()->footer;
        $user['developed_by'] = Setting::first()->developed_by;

        $permissions = Auth::user()->roles()->first()->permissions->pluck('name');

        $products_alerts = product_warehouse::join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->selectRaw('product_warehouse.product_id, SUM(product_warehouse.qte) as total_quantity, products.stock_alert')
            ->whereNull('product_warehouse.deleted_at')
            ->groupBy('product_warehouse.product_id', 'products.stock_alert')
            ->havingRaw('total_quantity <= products.stock_alert')
            ->count();
        //! added for expire soon product notification
        $products = Product::where('is_expire_date', true)
            ->whereNull('deleted_at')
            ->get(['id', 'expiry_date', 'expire_alert']);
        $count = 0;
        foreach ($products as $product) {
            $productWarQty = product_warehouse::where("product_id", $product->id)->sum('qte');

            if ($productWarQty <= 0) {
                continue;
            }
            $expiryDate = $product->expiry_date;
            if ($expiryDate) {
                $daysLeft = now()->diffInDays($expiryDate, false);
                if ($daysLeft < $product->expire_alert) {
                    $count++;
                }
            }
        }
        $today = Carbon::today();

        $countCustomNotifications = CustomNotification::where('due_date', '>=', $today)
            ->whereNull('deleted_at')
            ->count();

        $setting = Setting::first();
        $today = \Carbon\Carbon::today();

        $transferCount = Transfer::whereDay('date', $today)->count();

        // Here get the invoice setting.

        $customBillSetting = CustomBillSetting::all();
        $systemBillSetting = SystemBill::all();

        $invoiceSettings = $customBillSetting->map(function ($customSetting) use ($systemBillSetting) {
            // Find the matching system setting by ID
            $systemSetting = $systemBillSetting->firstWhere('warehouse_id', $customSetting->warehouse_id);
            
            return array_merge($customSetting->toArray(), $systemSetting ? $systemSetting->toArray() : []);
        });

        // this barcode is need for now in create product page.
        $products = Product::select('id','code','name','type_product','code as barcode')->get();

        return response()->json([
            'success' => true,
            'dateFormat'=> $user->date_type,
            'user' => $user,
            'notifs' => $products_alerts,
            'count_soon_expire_products' => $count,
            'count_transfers' => $transferCount,
            'countCustomNotifications' => $countCustomNotifications,
            'permissions' => $permissions,
            'is_unique_product_identifier_set' => $setting->is_unique_product_identifier_set,
            'is_expiry_sat' => $setting->is_expiryDate_set,
            'setting'   => Setting::first(),
            'groups' =>  Group::all(),
            'currencies' => Currency::all(),
            'moneyAccounts' => $this->getMoneyAccountData(),
            'invoiceSettings' => $invoiceSettings,
            'warehouses' => Warehouse::all(),
            'products'=> $products,
        ]);
    }

    //------------- GET USER ROLES ---------\\

    public function GetUserRole(Request $request)
    {

        $roles = Auth::user()->roles()->with('permissions')->first();

        $data = [];
        if ($roles) {
            foreach ($roles->permissions as $permission) {
                $data[] = $permission->name;

            }
            return response()->json(['success' => true, 'data' => $data]);
        }

    }

    //------------- STORE NEW USER ---------\\

    public function store(Request $request)
    {

        // dd($request->all());
        $this->authorizeForUser($request->user('api'), 'create', User::class);
        $this->validate($request, [
            'email' => 'required|unique:users',
        ], [
            'email.unique' => 'This Email already taken.',
        ]);
        \DB::transaction(function () use ($request) {
            if ($request->hasFile('avatar')) {

                $image = $request->file('avatar');
                $filename = rand(11111111, 99999999) . $image->getClientOriginalName();

                $image_resize = Image::make($image->getRealPath());
                $image_resize->resize(128, 128);
                $image_resize->save(public_path('/images/avatar/' . $filename));

            } else {
                $filename = 'no_avatar.png';
            }

            $User = new User;
            $User->firstname = $request['firstname'];
            $User->lastname = $request['lastname'];
            $User->username = $request['username'];
            $User->email = $request['email'];
            $User->phone = $request['phone'];
            $User->password = Hash::make($request['password']);
            $User->avatar = $filename;
            $User->role_id = 1;   // set the role to 1 for now
        
            $User->save();

            $role_user = new role_user;
            $role_user->user_id = $User->id;
            $role_user->role_id = 1;
            $role_user->save();


        }, 10);

        return response()->json(['success' => true]);
    }

    //------------ function show -----------\\

    public function show($id)
    {
        //

    }

    public function edit(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', User::class);

        $assigned_warehouses = UserWarehouse::where('user_id', $id)->pluck('warehouse_id')->toArray();

        $assigned_moneyAccounts = DB::table('money_account_user')->where('user_id', $id)->pluck('money_account_id')->toArray();
        // $assigned_moneyAccounts = MoneyAccountUser::where('user_id', $id)->pluck('money_account_id')->toArray();
        $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $assigned_warehouses)->pluck('id')->toArray();
        $moneyAccounts = MoneyAccount::where('deleted_at', '=', null)->whereIn('id', $assigned_moneyAccounts)->pluck('id')->toArray();

        return response()->json([
            'assigned_warehouses' => $warehouses,
            'money_accounts' => $moneyAccounts,
        ]);
    }

    //------------- UPDATE  USER ---------\\

    public function update(Request $request, $id)
    {
        // dd($request->all(),$id);
        $this->authorizeForUser($request->user('api'), 'update', User::class);

        $this->validate($request, [
            'email' => 'required|email|unique:users',
            'email' => Rule::unique('users')->ignore($id),
        ], [
            'email.unique' => 'This Email already taken.',
        ]);

        \DB::transaction(function () use ($id, $request) {
            $user = User::findOrFail($id);
            $current = $user->password;

            if ($request->NewPassword != 'null') {
                if ($request->NewPassword != $current) {
                    $pass = Hash::make($request->NewPassword);
                } else {
                    $pass = $user->password;
                }

            } else {
                $pass = $user->password;
            }

            $currentAvatar = $user->avatar;
            if ($request->avatar != $currentAvatar) {

                $image = $request->file('avatar');
                $path = public_path() . '/images/avatar';
                $filename = rand(11111111, 99999999) . $image->getClientOriginalName();

                $image_resize = Image::make($image->getRealPath());
                $image_resize->resize(128, 128);
                $image_resize->save(public_path('/images/avatar/' . $filename));

                $userPhoto = $path . '/' . $currentAvatar;
                if (file_exists($userPhoto)) {
                    if ($user->avatar != 'no_avatar.png') {
                        @unlink($userPhoto);
                    }
                }
            } else {
                $filename = $currentAvatar;
            }

            User::whereId($id)->update([
                'firstname' => $request['firstname'],
                'lastname' => $request['lastname'],
                'username' => $request['username'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'password' => $pass,
                'avatar' => $filename,
                'statut' => $request['statut'],
                'role_id' => $request['role'],

            ]);

            role_user::where('user_id', $id)->update([
                'user_id' => $id,
                'role_id' => $request['role'],
            ]);

            $user_saved = User::where('deleted_at', '=', null)->findOrFail($id);
            $user_saved->assignedWarehouses()->sync($request['assigned_warehouse_to']);
            $user_saved->assignedMoneyAccounts()->sync($request['assigned_moneyAccounts_to']);

        }, 10);

        return response()->json(['success' => true]);

    }


    //------------- UPDATE PROFILE ---------\\

    public function updateProfile(Request $request)
    {
        $id = Auth::user()->id;
        $user = User::findOrFail($id);
        $current = $user->password;

        if ($request->NewPassword != 'undefined') {
            if ($request->NewPassword != $current) {
                $pass = Hash::make($request->NewPassword);
            } else {
                $pass = $user->password;
            }

        } else {
            $pass = $user->password;
        }

        $currentAvatar = $user->avatar;
        if ($request->avatar != $currentAvatar) {

            $image = $request->file('avatar');
            $path = public_path() . '/images/avatar';
            $filename = rand(11111111, 99999999) . $image->getClientOriginalName();

            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(128, 128);
            $image_resize->save(public_path('/images/avatar/' . $filename));

            $userPhoto = $path . '/' . $currentAvatar;

            if (file_exists($userPhoto)) {
                if ($user->avatar != 'no_avatar.png') {
                    @unlink($userPhoto);
                }
            }
        } else {
            $filename = $currentAvatar;
        }

        User::whereId($id)->update([
            'firstname' => $request['firstname'],
            'lastname' => $request['lastname'],
            'username' => $request['username'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'password' => $pass,
            'avatar' => $filename,

        ]);

        return response()->json(['avatar' => $filename, 'user' => $request['username']]);

    }

    //----------- IsActivated (Update Statut User) -------\\

    public function IsActivated(request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', User::class);

        $user = Auth::user();
        if ($request['id'] !== $user->id) {
            User::whereId($id)->update([
                'statut' => $request['statut'],
            ]);
            return response()->json([
                'success' => true,
            ]);
        } else {
            return response()->json([
                'success' => false,
            ]);
        }
    }

    public function GetPermissions()
    {
        $roles = Auth::user()->roles()->with('permissions')->first();
        $data = [];
        if ($roles) {
            foreach ($roles->permissions as $permission) {
                $item[$permission->name]['slug'] = $permission->name;
                $item[$permission->name]['id'] = $permission->id;

            }
            $data[] = $item;
        }
        return $data[0];

    }

    //------------- GET USER Auth ---------\\

    public function GetInfoProfile(Request $request)
    {
        $data = Auth::user();
        return response()->json(['success' => true, 'user' => $data]);
    }




    public function getUserSettings(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'view', User::class);

        $user = Auth::user();

        $zones_array = array();
        $timestamp = time();
        foreach (timezone_identifiers_list() as $key => $zone) {
            date_default_timezone_set($zone);
            $zones_array[$key]['zone'] = $zone;
            $zones_array[$key]['diff_from_GMT'] = 'UTC/GMT ' . date('P', $timestamp);
            $zones_array[$key]['label'] = $zones_array[$key]['diff_from_GMT'] . ' - ' . $zones_array[$key]['zone'];
        }

        $Currencies = Currency::where('deleted_at', null)->get(['id', 'name']);
        $clients = People::where('deleted_at', '=', null)->filter($request)->get(['id', 'name']);
  
        //get warehouses assigned to user
        $warehouseData = $this->getWarehousesData();

        return response()->json([
            'user_settings' => $user,
            'currencies' => $Currencies,
            'clients' => $clients,
            'warehouses' => $warehouseData['warehouses'],
            'zones_array' => $zones_array,
        ], 200);
    }


    //------------- UPDATE USER SETTINGS ---------\\

    public function updateUserSetting(UpdateUserRequest $request)
    {
        $user = Auth::user();

        $validated = $request->validated();
    
        $user->default_currency = $validated['default_currency'] ?? $user->default_currency;
        $user->default_language = $validated['default_language'] ?? $user->default_language;
        $user->default_customer = $validated['default_customer'] ?? $user->default_customer;
        $user->default_warehouse = $validated['default_warehouse'] ?? $user->default_warehouse;
        $user->timezone = $validated['timezone'] ?? $user->timezone;
        $user->date_type = $validated['date_type'] ?? $user->date_type;
        $user->whatsapp_session_name = $validated['whatsapp_session_name'] ?? $user->whatsapp_session_name;
        $user->whatsapp_api_key = $validated['whatsapp_api_key'] ?? $user->whatsapp_api_key;

        $user->save();
        
        config(['app.timezone' => Auth::user()->timezone]);
        date_default_timezone_set(Auth::user()->timezone);
           

        Artisan::call('config:cache');
        Artisan::call('config:clear');

        return response()->json(['success' => true, 'message' => 'User settings updated successfully.']);
    }

}
