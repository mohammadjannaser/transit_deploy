<?php

namespace App\Http\Resources;

use App\Models\MoneyAccount;
use App\Models\PurchaseReturn;
use App\Models\ShippmentCost;
use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $shipments = ShippmentCost::where('purchase_id', $this->id)->get();
        $shipmentInDifferentCurrencies = [];
        foreach ($shipments as $shipment) {
            $currency_id = MoneyAccount::where('id', $shipment->money_account_id)->value('currency_id');
            if (!isset($shipmentInDifferentCurrencies[$currency_id])) {
                $shipmentInDifferentCurrencies[$currency_id] = $shipment->amount;
            } else {
                $shipmentInDifferentCurrencies[$currency_id] += $shipment->amount;
            }
        }
        $shipmentInDifferentCurrenciesFormatted = [];
        foreach ($shipmentInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $shipmentInDifferentCurrenciesFormatted[] = "{$amount}{$currencyCode}";
        }
        $purchasereturn_id = null;
        $purchase_has_return="";
        if (PurchaseReturn::where('purchase_id', $this->id)->whereNull('deleted_at')->exists()) {
            $PurchaseReturn = PurchaseReturn::where('purchase_id', $this->id)->whereNull('deleted_at')->first();
            $purchasereturn_id = $PurchaseReturn->id;
            $purchase_has_return = 'yes';
        } else {
            $purchase_has_return = 'no';
        }
        $currencyCode = CurrencyService::getStoredCurrency($this->currency_id);
        $formatedDate=DateFormatter::format($this->date);
        return[
          
                'id' => $this->id,
                'date' => $formatedDate,
                'Ref' => $this->Ref,
                'warehouse_name' => $this->warehouse->name??null,
                'warehouse_id' => $this->warehouse_id,
                'discount' => $this->discount,
                'shipping' => $this->shipping,
                'statut' => $this->statut,
                'people_id' => $this->people->id??null,
                'provider_name' => $this->people->name??null,
                'provider_email' => $this->people->email??null,
                'provider_tele' => $this->people->phone??null,
                'provider_adr' => $this->people->address??null,
                'custom_bill_number' => $this->custom_bill_number,
                'GrandTotal' => number_format($this->GrandTotal, 2 ) . ' ' . $currencyCode,
                'paid_amount' => number_format($this->paid_amount, 2 ) . ' ' . $currencyCode,
                'only_GrandTotal' => number_format($this->GrandTotal, 2 ),
                'only_paid_amount' => number_format($this->paid_amount, 2 ),
                'only_due' => number_format($this->GrandTotal - $this->paid_amount, 2 ),
                'due' => number_format($this->GrandTotal - $this->paid_amount, 2 ) . ' ' . $currencyCode,
                'currency' => $currencyCode,
                'currency_id' => $this->currency_id,
                'currency_rate' => $this->currency->rate,
                'payment_status' => $this->payment_statut,
                'totalShipment' => !empty($shipmentInDifferentCurrenciesFormatted) ? implode(' | ', $shipmentInDifferentCurrenciesFormatted) : '',
                'purchase_has_return'=>$purchase_has_return,
                'purchasereturn_id'=>$purchasereturn_id
        ];
    }
}
