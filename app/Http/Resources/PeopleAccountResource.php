<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use phpDocumentor\Reflection\Types\Nullable;

class PeopleAccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'currency_id' => $this->currency_id,
            'people_id' => $this->people_id,
            'amount' => $this->amount,
            'amount_with_currency' => $this->amount . ' ' . $this->currency->code??null,
            'currency' => [
                'code' => $this->currency->code ?? null,
                'rate' => $this->currency->rate ?? null
            ],
            'people' => [
                'name' => $this->people->name ?? null,
            ]
        ];
    }
}
