<?php

namespace App\Http\Resources;

use App\Models\MoneyAccount;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class UniqueIdentifierResource extends JsonResource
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
            'product_id' => $this->product_id,
            'is_exist' => $this->is_exist,
            'product_name' => $this->product->name,
            'custom_unique_number1' => $this->custom_unique_number1,
            'custom_unique_number2' => $this->custom_unique_number2,
            'custom_unique_number3' => $this->custom_unique_number3,

        ];
    }

}
