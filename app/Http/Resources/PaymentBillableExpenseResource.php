<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentBillableExpenseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $currencyCode = $this->currency->code ?? null;
        return [
            'id' => $this->id,
            'date' => $this->date,
            'Ref' => $this->ref,
            'montant' => $this->montant,
            'origin_payment' => $this->montant,
            'montant_with_currency' => $this->montant . ' ' . $currencyCode,
            'description' => $this->description,
            'billable_expense_id' => $this->billableExpense->id ?? null,
            'money_account_id' => $this->moneyAccount->id ?? null,
            'money_account_name' => $this->moneyAccount->name ?? null,
            'money_account' => [
                'id' => $this->moneyAccount->id,
                'name' => $this->moneyAccount->name,
                'currency_id' => $this->moneyAccount->currency->id ?? null,
                'rate' => $this->moneyAccount->currency->rate ?? null,
            ],
            'currency_id' => $this->currency->id ?? null,
            'currency_code' => $currencyCode,
        ];
    }
}
