<?php

namespace App\Http\Resources;

use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class ShippmentCostResource extends JsonResource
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
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
            'moneyAccountName'=>$this->moneyAccount->name,
            'moneyAccount' => [
                'id' => $this->moneyAccount->id,
                'name' => $this->moneyAccount->name,
            ],
            'currency' =>$this->currency->code, 
            'date' => $this->date,
            'formatedDate' => $formatedDate,
            'description' => $this->description??"",
            'amount' => $this->amount,
            'totalAmount' => $this->amount . ' ' .$this->currency->code,
        ];
    }
}
