<?php

namespace App\Http\Resources;

use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleReturnResource extends JsonResource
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
        $currencyCode=CurrencyService::getStoredCurrency($this->currency_id);
        return[
                'id' => $this->id,
                'date' => $formatedDate,
                'Ref' => $this->Ref,
                'discount' => $this->discount,
                'shipping' => $this->shipping,
                'currency_id' => $this->currency_id,
                'statut' => $this->statut,
                'qte_retturn' => $this->qte_retour,
                'warehouse_name' => $this->warehouse->name??null,
                'sale_ref' => $this->sale ? $this->sale->Ref : '---',
                'sale_id' => $this->sale ? $this->sale->id : NULL,
                'people_id' => $this->people->id??null,
                'client_name' => $this->people->name??null,
                'client_email' => $this->people->email??null,
                'client_tele' => $this->people->phone??null,
                'currency' => $currencyCode,
                'currency_rate' => $this->currency->rate,
                'client_adr' => $this->people->address??null,
                'GrandTotal' => number_format($this->GrandTotal, 2, ) . ' ' . $currencyCode,
                'paid_amount' => number_format($this->paid_amount, 2, ) . ' ' . $currencyCode,
                'due' => number_format($this->GrandTotal - $this->paid_amount, 2, ) . ' ' . $currencyCode,
                'payment_status' => $this->payment_statut,
                
        ];
    }
}
