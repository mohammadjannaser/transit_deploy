<?php

namespace App\Http\Resources;

use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class QuotationResource extends JsonResource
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
            'statut' => $this->statut,
            'warehouse_name' => $this->warehouse->name,
            'client_name' => $this->people->name,
            'client_email' => $this->people->email,
            'GrandTotal' => $this->GrandTotal . ' ' . $currencyCode,
            'currency' => $currencyCode,
        ];
    }
}
