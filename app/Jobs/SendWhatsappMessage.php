<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class SendWhatsappMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $peopleStatement;
    protected $invoiceLink;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($peopleStatement,$invoice_link)
    {
        Log::info("construct method whatsapp job");
        $this->peopleStatement = $peopleStatement;
        $this->invoiceLink = $invoice_link;
    }

    /**
     * Execute the job.
     *
     * @return void 
     */
    public function handle()
    {
        WhatsappService::sendWhatsappMessage($this->peopleStatement,$this->invoiceLink);        
    }
}
