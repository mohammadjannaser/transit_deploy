<?php

namespace App\Services;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;


class WhatsappService
{

    private static function prepareMessage($model)
    {

        // use *text* for bold text
        // use _text_ for italic text
        // use \r for new line

        $message = '';
        $message .= '*سلام ' . $model->people->name . '*';
        $message .= "\r\n";
        $message .= 'مقدار: ' . $model->amount . ' ' . $model->currency->code;
        $message .= "\r\n";

        switch ($model->type) {
            case 'PaymentSent':
                $message .= 'شما پول دریافت نموده اید';
                break;
            case 'PaymentReceived':
                $message .= 'شما پول پرداخت نموده اید';
                break;
            case 'purchase':
                $message .= 'از شما خریداری نموده ایم';
                break;
            case 'purchase_payment':
                $message .= 'شما پول دریافت نموده اید';
                break;

            case 'sale':
                $message .= 'شما خریداری نموده اید';
                break;
            case 'sale_payment':
                $message .= 'شما پول پرداخت نموده اید';
                break;

            case 'purchase_return':
                $message .= 'خریداری واپس شده است';
                break;
            case 'purchase_return_payment':
                $message .= 'شما پول پرداخت نموده اید';
                break;
            case 'sale_return':
                $message .= 'جنس واپسی نموده اید';
                break;
            case 'sale_return_payment':
                $message .= 'شما پول دریافت نموده اید';
                break;
            case 'expense':
                $message .= 'مصارف شده است';
                break;
            case 'bill_expense':
                $message .= 'از شما خریداری شده است';
                break;

            case 'expense_payment':
                $message .= 'شما پول دریافت نموده اید';
                break;

            case 'payment_bill_expense':
                $message .= 'شما پول دریافت نموده اید';
                break;
            case 'GeneratePayslip':
                $message .= 'معاش حواله شد';
                break;
            case 'PaySalary':
                $message .= 'معاش پرداخت شد';
                break;
            case 'OpeningBalance':
                $message .= "حساب ساخته شد.";
                break;


        }
        $message .= "\r\n";
        $message .= 'تاریخ: ' . $model->date;
        $message .= "\r\n";

        $message .= $model->description != null ? 'توضیحات: ' . $model->description . '. ' : '';
        $message .= "\r\n";

        $message .= "ممنون شما";
        $message .= "\r\n";

        $message .=  'سیستم حسابداری الیت بوک';
        $message .= "\r\n";


        return $message;
    }



    private static function preparePhone($model)
    {
        return $model->people->phone;
    }


    public static function sendWhatsappMessage($model, $invoice_link = null)
    {
 
        $message = self::prepareMessage($model);
        $phone = self::preparePhone($model);

        $api_key = User::find(Auth::id())->whatsapp_api_key;
        $session_name = User::find(Auth::id())->whatsapp_session_name;

        Log::info("Whatsapp send Message. Invoice link : $invoice_link");
        Log::info("Whatsapp send Message. Phone : $phone");
        Log::info("Whatsapp send Message. Api key : $api_key");
        Log::info("Whatsapp send Message. Session name : $session_name");

        $media = $invoice_link ? "document" : null;

        
        if (!$phone || strlen($phone) < 10 || !$api_key || strlen($api_key) < 5) {
            return;
        }
        self::sendMessage($phone, $message, $session_name, $api_key, $media , $invoice_link);
    }

    private static function sendMessage($number, $message, $session_name = null, $api_key = null, $media = null, $url = null)
    {

        $apiUrl = 'https://wisevalley.cloud/api/whatsapp/send';

        $contact = array_merge(
            [
                'number' => $number,
                'message' => $message,
            ],
            $media ? ['media' => $media] : [],
            $session_name ? ['session_name' => $session_name] : [],
            $url ? ['url' => $url] : []
        );


        $postData = ['contact' => [$contact]];

        $headers = [
            "Api-key"=> $api_key,
            "Content-Type" => 'application/json',
        ];

        $response = Http::withHeaders($headers)->post($apiUrl,$postData);
        Log::info($response);
        
        if ($response->successful()) {
            Log::info("Message sent successfull");
            return response()->json(['message' => 'Communication sent successfully'], 200);
        }

        Log::info("Message failed to send");
        return response()->json(['message' => 'Failed to send communication'], 500);


    }

}
