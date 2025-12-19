<?php

namespace App\Models;

use App\Jobs\SendWhatsappMessage;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public static function booted()
    {
        static::created(function ($invoice) {
            $sale = Sale::where('id', $invoice->sale_id)->first();
            $peopleStatement = PeopleStatement::where('record_id', $sale->id)->where('type', 'sale')->first();
            // $publicPath = asset($invoice->file_path);
            $invoice_link = asset($invoice->file_path);
            Log::info("Invoice Created");

            WhatsappService::sendWhatsappMessage($peopleStatement, $invoice_link);
        });
    }
}
