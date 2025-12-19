<?php

namespace App\Http\Resources;

use App\Models\MoneyAccount;
use App\Models\PeopleAccount;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class PeopleStatementResource extends JsonResource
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
            'type' => $this->type,
            'date' => $this->date,
            'formatedDate' => $formatedDate,
            'amount'    => $this->currency->code . ' ' . number_format($this->amount,2),
            'balance'   => $this->currency->code . ' ' . $this->balance,
            'only_amount' => number_format($this->amount,2),
            'debit_or_credit' => $this->debit_or_credit,
            'currency_id' => $this->currency_id,
            'people_id' => $this->people_id,
            'people_account_id' => $this->people_account_id,
            'account_id' => $this->money_account_id,
            'previous_due' => $this->previousDue($this->amount,$this->currency_id,$this->people_id),
            'total_balance' => $this->people->balance(),
            'moneyAccount' => MoneyAccount::where('id', $this->money_account_id)->first(),
            'stakeholderAccount' => PeopleAccount::where('id', $this->people_account_id)->first(),
            'invoice_number' => $this->invoice_number,
            'image' => $this->image != null ? asset('images/statements/' . $this->image) : null,
            'description' => $this->description,
            'currency' => [
                'code' => $this->currency->code ?? null,
                'rate' => $this->currency->rate ?? null,
            ],
            'people' => [
                'name' => $this->people->name ?? null,
            ],
            'people_account' => [
                'name' => $this->people_account->name ?? null,
            ],
            'ref' => $this->ref,
        ];    
    }

    public function previousDue($paid,$currency_id,$people_id)
    {
        $peopleAccounts = PeopleAccount::where('people_id', $people_id)->with('currency')->get();

        return $peopleAccounts->map(function ($account) use ($paid, $currency_id) {

            if(isset($currency_id) && $account->currency_id == $currency_id){

                return $account->currency->code . ' ' . round($account->amount + $paid , 2);
            }
        })->filter()->implode('|');

    }
}
