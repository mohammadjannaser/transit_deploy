<?php

namespace App\Http\Resources;

use App\Models\PaymentBillableExpense;
use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource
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
        ];
    }
}
