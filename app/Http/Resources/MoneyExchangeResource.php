<?php

namespace App\Http\Resources;

use App\Models\PeopleAccount;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class MoneyExchangeResource extends JsonResource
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

        $fromAccount=PeopleAccount::where('id',$this->from_account_id)->first();
        $toAccount=PeopleAccount::where('id',$this->to_account_id)->first();
        return [
            'id' => $this->id,
            'from_account' => $this->from_account_id,
            'to_account' => $this->to_account_id,
            'from_amount' => $this->from_account_amount,
            'amountWithCurrency1'=>$this->from_account_amount.' '.$fromAccount->currency->code,
            'to_amount' => $this->to_account_amount,
            'amountWithCurrency2'=>$this->to_account_amount.' '.$toAccount->currency->code,
            'date' => $formatedDate,
            'description' => $this->description,
            'fromAccount' => $fromAccount,
            'toAccount' => $toAccount,
        ];
    }
}
