<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\People;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Warehouse;
use App\Models\PosSetting;
use App\Models\sms_gateway;
use Illuminate\Http\Request;
use App\Models\UserWarehouse;
use App\Models\CurrencyConverter;
use App\Models\CustomBillSetting;
use App\Services\WhatsappService;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Artisan;
use Intervention\Image\ImageManagerStatic as Image;

class SettingsController extends Controller
{


    //-------------- Update  Settings ---------------\\

    public function update(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Setting::class);

        $setting = Setting::findOrFail($id);
        $currentAvatar = $setting->logo;
        if ($request->logo != $currentAvatar) {

            $image = $request->file('logo');
            $path = public_path() . '/images';
            $filename = rand(11111111, 99999999) . $image->getClientOriginalName();

            $image_resize = Image::make($image->getRealPath());
            $image_resize->resize(80, 80);
            $image_resize->save(public_path('/images/' . $filename));

            $userPhoto = $path . '/' . $currentAvatar;
            if (file_exists($userPhoto)) {
                if ($setting->logo != 'logo-default.png') {
                    @unlink($userPhoto);
                }
            }
        } else {
            $filename = $currentAvatar;
        }
        if ($request['currency'] != 'null') {
            $currency = $request['currency'];
        } else {
            $currency = null;
        }

        if ($request['people'] != 'null') {
            $people = $request['people'];
        } else {
            $people = null;
        }

        if ($request['warehouse'] != 'null') {
            $warehouse = $request['warehouse'];
        } else {
            $warehouse = null;
        }



        if ($request['default_language'] != 'null') {
            $default_language = $request['default_language'];
        } else {
            $default_language = 'en';
        }
        Setting::whereId($id)->update([
            'currency_id' => $currency,
            'people_id' => $people,
            'warehouse_id' => $warehouse,
            'email' => $request['email'],
            'default_language' => $default_language,
            'CompanyName' => $request['CompanyName'],
            'CompanyPhone' => $request['CompanyPhone'],
            'CompanyAdress' => $request['CompanyAdress'],
            'footer' => $request['footer'],
            'developed_by' => $request['developed_by'],
            'is_invoice_footer' => $request['is_invoice_footer'] == 'true' ? 1 : 0,
            'invoice_footer' => $request['invoice_footer'],
            'logo' => $filename,
        ]);

        // 'sms_gateway' => $sms_gateway,
        $this->setEnvironmentValue([
            'APP_TIMEZONE' => $request['timezone'] !== null ? '"' . $request['timezone'] . '"' : '"Asia/Kabul"',
        ]);

        Currency::where('id', $setting->currency_id)->update(['default_currency' => false]);
        Currency::where('id', $currency)->update(['default_currency' => true]);

        Artisan::call('config:cache');
        Artisan::call('config:clear');

        return response()->json(['success' => true]);
    }



    public function get_bill_Settings(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'pos_settings', Setting::class);
        $warehouse_id = $request->warehouse_id;
        $customBillSetting = CustomBillSetting::
            where('warehouse_id', $warehouse_id)->
            whereNull('deleted_at')->first();

        return response()->json([
            'custom_bill_setting' => $customBillSetting
        ], 200);
    }




    //-------------- Update Pos settings ---------------\\


    public function update_pos_settings(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'pos_settings', Setting::class);

        request()->validate([
            'note_customer' => 'required',
        ]);

        PosSetting::whereId($id)->update([
            'note_customer' => $request['note_customer'],
            'show_note' => $request['show_note'],
            'show_barcode' => $request['show_barcode'],
            'show_discount' => $request['show_discount'],
            'show_customer' => $request['show_customer'],
            'show_email' => $request['show_email'],
            'show_phone' => $request['show_phone'],
            'show_address' => $request['show_address'],
            'is_printable' => $request['is_printable'] == 'true' ? 1 : 0,
        ]);

        return response()->json(['success' => true]);
    }

    public function update_Custom_Bill_settings(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'pos_settings', Setting::class);

        request()->validate([
            'note_customer' => 'required',
        ]);

        CustomBillSetting::whereId($id)->update([
            'show_qty' => (int) $request['show_qty'],
            'show_unit' => (int) $request['show_unit'],
            'show_price' => (int) $request['show_price'],
            'show_sub_total' => (int) $request['show_sub_total'],
            'show_net_total' => (int) $request['show_net_total'],
            'show_shiping' => (int) $request['show_shiping'],
            'show_discount' => (int) $request['show_discount'],
            'show_detail_discount' => (int) $request['show_detail_discount'],
            'show_bill_total' => (int) $request['show_bill_total'],
            'show_bill_paid' => (int) $request['show_bill_paid'],
            'show_current_remains' => (int) $request['show_current_remains'],
            'show_previous_remains' => (int) $request['show_previous_remains'],
            'show_customer_phone' => (int) $request['show_customer_phone'],
            'show_total_remains' => (int) $request['show_total_remains'],
            'show_phone' => (int) $request['show_phone'],
            'show_address' => (int) $request['show_address'],
            'show_email' => (int) $request['show_email'],
            'note_customer' => $request['note_customer'],
            'show_customer' => (int) $request['show_customer'],
            'show_expiry_date' => (int) $request['show_expiry_date'],
            'show_batch_no' => (int) $request['show_batch_no'],
            'show_barcode' => (int) $request['show_barcode'],
            'show_category' => (int) $request['show_category'],
            'show_created_by' => (int) $request['show_created_by'],
            'show_brand' => (int) $request['show_brand'],
            'show_note' => (int) $request['show_note'],
            'show_manufacture_date' => (int) $request['show_manufacture_date'],
            'show_generic_name' => (int) $request['show_generic_name'],
            'show_miladi_date' => (int) $request['show_miladi_date'],
            'show_hijri_date' => (int) $request['show_hijri_date']
        ]);

        return response()->json(['success' => true]);
    }


    //-------------- Get All Settings ---------------\\

    public function getSettings(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Setting::class);

        $settings = Setting::where('deleted_at', '=', null)->first();
        if ($settings) {
            if ($settings->currency_id) {
                if (Currency::where('id', $settings->currency_id)->where('deleted_at', '=', null)->first()) {
                    $item['currency_id'] = $settings->currency_id;
                } else {
                    $item['currency_id'] = '';
                }
            } else {
                $item['currency_id'] = '';
            }

            if ($settings->people_id) {
                if (People::where('id', $settings->people_id)->where('deleted_at', '=', null)->first()) {
                    $item['people_id'] = $settings->people_id;
                } else {
                    $item['people_id'] = '';
                }
            } else {
                $item['people_id'] = '';
            }

            if ($settings->warehouse_id) {
                if (Warehouse::where('id', $settings->warehouse_id)->where('deleted_at', '=', null)->first()) {
                    $item['warehouse_id'] = $settings->warehouse_id;
                } else {
                    $item['warehouse_id'] = '';
                }
            } else {
                $item['warehouse_id'] = '';
            }


            $item['id'] = $settings->id;
            $item['is_default_currency_set'] = $settings->is_default_currency_set;
            $item['email'] = $settings->email;
            $item['CompanyName'] = $settings->CompanyName;
            $item['CompanyPhone'] = $settings->CompanyPhone;
            $item['CompanyAdress'] = $settings->CompanyAdress;
            $item['logo'] = $settings->logo;
            $item['custom_unique_number1'] = $settings->custom_unique_number1;
            $item['custom_unique_number2'] = $settings->custom_unique_number2;
            $item['custom_unique_number3'] = $settings->custom_unique_number3;

            $item['footer'] = $settings->footer;
            $item['developed_by'] = $settings->developed_by;
            $item['default_language'] = $settings->default_language;
            $item['is_invoice_footer'] = $settings->is_invoice_footer;

            $item['is_manufactureDate_set'] = $settings->is_manufactureDate_set;
            $item['is_expiryDate_set'] = $settings->is_expiryDate_set;
            $item['is_batch_no_set'] = $settings->is_batch_no_set;

            $item['is_unique_product_identifier_set'] = $settings->is_unique_product_identifier_set;
            $item['invoice_footer'] = $settings->invoice_footer;
            $item['expiration_date'] = $settings->expiration_date;
            $item['api_key'] = $settings->api_key;
            $item['session_name'] = $settings->session_name;
            $expirationDate = Carbon::parse($settings->expiration_date);
            $today = Carbon::now();
            $daysRemaining = $expirationDate->diffInDays($today);
            $item['days_remaining'] = $daysRemaining;
            $item['timezone'] = env('APP_TIMEZONE') == null ? 'Asia/Kabul' : env('APP_TIMEZONE');

            $zones_array = array();
            $timestamp = time();
            foreach (timezone_identifiers_list() as $key => $zone) {
                date_default_timezone_set($zone);
                $zones_array[$key]['zone'] = $zone;
                $zones_array[$key]['diff_from_GMT'] = 'UTC/GMT ' . date('P', $timestamp);
                $zones_array[$key]['label'] = $zones_array[$key]['diff_from_GMT'] . ' - ' . $zones_array[$key]['zone'];
            }

            $Currencies = Currency::where('deleted_at', null)->get(['id', 'name']);
            $clients = People::where('deleted_at', '=', null)->get(['id', 'name']);
            // $sms_gateway = sms_gateway::where('deleted_at', '=', null)->get(['id', 'title']);

            //get warehouses assigned to user
            $user_auth = auth()->user();
            if ($user_auth->is_all_warehouses) {
                $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
            } else {
                $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
                $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
            }

            return response()->json([
                'settings' => $item,
                'currencies' => $Currencies,
                'clients' => $clients,
                'warehouses' => $warehouses,
                'sms_gateway' => [],
                'zones_array' => $zones_array,
            ], 200);
        } else {
            return response()->json(['statut' => 'error'], 500);
        }
    }

    public function whatsAppConfiguration(Request $request)
    {
        $setting = Setting::whereNull('deleted_at')->first();
        $setting->update([
            'api_key' => $request['api_key'],
            'session_name' => $request['session_name'],
        ]);
        return response()->json(['success' => true]);
    }
    //-------------- Clear_Cache ---------------\\

    public function Clear_Cache(Request $request)
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
    }


    //-------------- Set Environment Value ---------------\\

    public function setEnvironmentValue(array $values)
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);
        $str .= "\r\n";
        if (count($values) > 0) {
            foreach ($values as $envKey => $envValue) {

                $keyPosition = strpos($str, "$envKey=");
                $endOfLinePosition = strpos($str, "\n", $keyPosition);
                $oldLine = substr($str, $keyPosition, $endOfLinePosition - $keyPosition);

                if (is_bool($keyPosition) && $keyPosition === false) {
                    // variable doesnot exist
                    $str .= "$envKey=$envValue";
                    $str .= "\r\n";
                } else {
                    // variable exist                    
                    $str = str_replace($oldLine, "$envKey=$envValue", $str);
                }
            }
        }

        $str = substr($str, 0, -1);
        if (!file_put_contents($envFile, $str)) {
            return false;
        }

        app()->loadEnvironmentFrom($envFile);

        return true;
    }

    public function set_default_currency()
    {
        $setting = Setting::where('deleted_at', null)->first();

        // Check if the setting record exists
        if ($setting) {
            // Set the is_default_currency_set attribute to true
            $setting->is_default_currency_set = true;

            // Save the updated setting
            $setting->save();

            return response()->json(['status' => 'success'], 200);
        } else {
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function getCurrency()
    {
        $currencies = Currency::whereNull('deleted_at')->whereNotNull('rate')->get();

        $default_currency = Currency::where('default_currency', '=', true)->first();
        return response()->json(
            [
                'currencies' => $currencies,
                'default_currency' => $default_currency

            ],
            200

        );
    }

    public function getCurrencyCustomizer()
    {
        $currencies = Currency::whereNull('deleted_at')->whereNotIn('id', [1])->get();

        return response()->json(
            [
                'currencies' => $currencies,


            ],
            200

        );
    }

    // this function is whern user want to set rate to currecies in customizer
    public function createCurrencyChanger(Request $request)
    {

        foreach ($request->currencies as $currency) {
            if ($currency['rate'] == 0) {
                $currency['rate'] = 1;
            }
            $currency = Currency::whereId($currency['id'])->update([

                'rate' => $currency['rate'],
            ]);
        }


        return response()->json(['success' => true], 200);
    }

    public function clearCurrentRate()
    {
        $clearRecords = CurrencyConverter::truncate();
        if ($clearRecords) {

            return response()->json(['success' => true], 200);
        } else {
            return response()->json(['success' => false], 500);
        }
    }

    public function pharma(Request $request)
    {

        // dd($request->all());
        $isManufactureDate = filter_var($request->is_manufacture_date_set, FILTER_VALIDATE_BOOLEAN);
        $isExpiryDate = filter_var($request->is_expiry_date_set, FILTER_VALIDATE_BOOLEAN);
        $is_batch_no_set = filter_var($request->is_batch_no_set, FILTER_VALIDATE_BOOLEAN);

        // Assuming you have a "Setting" model for the "settings" table
        $setting = Setting::first();
        if ($setting) {

            $setting->is_manufactureDate_set = $isManufactureDate;
            $setting->is_expiryDate_set = $isExpiryDate;
            $setting->is_batch_no_set = $is_batch_no_set;
            $setting->save();

        }

        return response()->json(array('setting' => $setting));
    }


    public function mobile(Request $request)
    {

        $is_unique_product_identifier_set = filter_var($request->is_unique_product_identifier_set, FILTER_VALIDATE_BOOLEAN);

        $setting = Setting::first();
        if ($setting) {

            if($is_unique_product_identifier_set)
            {
                // First Unique Number Can not bu null
                if (!$request->identifier1)
                {
                    return response()->json(['status' => 'failed','message' => 'Identifier 1 Can Not be Null'], 422);
                }
                $setting->custom_unique_number1 = $request->identifier1;
                $setting->custom_unique_number2 = $request->identifier2;
                $setting->custom_unique_number3 = $request->identifier3;
            }
            else
            {
                $setting->custom_unique_number1 = null;
                $setting->custom_unique_number2 = null;
                $setting->custom_unique_number3 = null;
            }

            $setting->is_unique_product_identifier_set = $is_unique_product_identifier_set;
            $setting->save();

        }

        return response()->json(array('setting' => $setting));
    }


}
