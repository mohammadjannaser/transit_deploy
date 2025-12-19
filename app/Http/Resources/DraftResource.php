<?php

namespace App\Http\Resources;

use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class DraftResource extends JsonResource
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
            'customer' => [
                'id' => $this->people->id,
                'name' => $this->people->name
            ],
            'date' => $formatedDate,
            'grand_total' => $this->grand_total . ' ' . $this->currency->code ?? null
        ];
    }
}
