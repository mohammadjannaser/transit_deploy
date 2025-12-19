<?php

namespace App\Http\Resources;

use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseStatementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $formatedDate = DateFormatter::format($this->date);
        return [
            'id' => $this->id,
            'date' => $formatedDate,
            'warehouse_name' => $this->warehouse->name ?? NULL,
            'quantity' => number_format($this->quantity, 2) . ' ' . $this->unit->ShortName ?? NULL,
            'value' => number_format($this->value, 2) . ' ' . $this->currency->code ?? null,
            'Ref' => $this->ref,
            'type' => $this->type,
        ];
    }
}
