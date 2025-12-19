<?php

namespace App\Http\Resources;

use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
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

        return [
            'id' => $this->id,
            'date' => $formatedDate,
            'shipment_ref' => $this->Ref,
            'status' => $this->status,
            'delivered_to' => $this->delivered_to,
            'shipping_address' => $this->shipping_address,
            'shipping_details' => $this->shipping_details,
            'sale_ref' => $this->sale->Ref,
            'sale_id' => $this->sale->id,
            'warehouse_name' => $this->sale->warehouse->name,
            'customer_name' => $this->sale->people->name,
        ];
    }
}
