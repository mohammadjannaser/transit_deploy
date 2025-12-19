<?php

namespace App\Http\Resources;

use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseReturnResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $formatedDate=DateFormatter::format($this->date);
        $currencyCode = CurrencyService::getStoredCurrency($this->currency_id);
        return [
            'id' => $this->id,
            'date' => $formatedDate,
            'Ref' => $this->Ref,
            'discount' => $this->discount,
            'shipping' => $this->shipping,
            'statut' => $this->statut,
            'purchase_ref' => $this->purchase ? $this->purchase->Ref : '---',
            'purchase_id' => $this->purchase ? $this->purchase->id : NULL,
            'warehouse_name' => $this->warehouse->name ?? null,
            'people_id' => $this->people->id ?? null,
            'provider_name' => $this->people->name ?? null,
            'provider_email' => $this->people->email ?? null,
            'provider_tele' => $this->people->phone ?? null,
            'provider_adr' => $this->people->address ?? null,
            'currency_id' => $this->currency_id,
            'currency_rate' => $this->currency->rate,
            'GrandTotal' => number_format($this->GrandTotal, 2, ) . ' ' . $currencyCode,
            'paid_amount' => number_format($this->paid_amount, 2, ) . ' ' . $currencyCode,
            'due' => number_format($this->GrandTotal - $this->paid_amount, 2, ) . ' ' . $currencyCode,
            'only_GrandTotal' => number_format($this->GrandTotal, 2, ),
            'only_paid_amount' => number_format($this->paid_amount, 2, ),
            'only_due' => number_format($this->GrandTotal - $this->paid_amount, 2, ),
            'currency' => $currencyCode,
            'payment_status' => $this->payment_statut,
        ];
    }
}
