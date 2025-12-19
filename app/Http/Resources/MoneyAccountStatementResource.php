<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MoneyAccountStatementResource extends JsonResource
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
            'date' => $this->created_at->format('Y-m-d H:i:s'),
            'type' => $this->type,
            'debit_or_credit' => $this->debit_or_credit,
            'moneyAccount_name' => $this->moneyAccount->name ?? null,
            'amount' => number_format($this->amount,2) . ' ' . ($this->currency->code ?? ''),
            'description' => $this->description,
        ];
    }
}
