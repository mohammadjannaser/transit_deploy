<?php

namespace App\Http\Resources;

use App\Models\MoneyAccount;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class MoneyTransferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        $from_account = MoneyAccount::where('id',$this->from_account_id)->first();
        $to_account = MoneyAccount::where('id',$this->to_account_id)->first();
        return [
            'id' => $this->id,
            'date' => $this->date,
            'display_date' => DateFormatter::format($this->date),
            'notes' => $this->notes,
            'from_account' => $from_account,
            'to_account' => $to_account,
            'from_account_amount' => $this->from_account_amount,
            'to_account_amount' => $this->to_account_amount,
            'to_account_currency' => $to_account->currency ? $to_account->currency->symbol : null,
            'from_account_currency' => $from_account->currency ? $from_account->currency->symbol : null,
            'to_account_rate' => $to_account->currency ? $to_account->currency->rate : null,
            'from_account_rate' => $from_account->currency ? $from_account->currency->rate : null,
        ];
    }

}
