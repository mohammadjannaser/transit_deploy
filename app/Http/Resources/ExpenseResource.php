<?php

namespace App\Http\Resources;

use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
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
        $currencyCode = CurrencyService::getStoredCurrency($this->currency_id);
        return [
            'id' => $this->id,
            'date' => $this->date,
            'formatedDate' => $formatedDate,
            'username' => $this->user->username ?? null,
            'Ref' => $this->Ref,
            'details' => $this->details,
            'amount_with_code' => $this->amount . ' ' . $currencyCode,
            'amount' => $this->amount,
            'warehouse_name' => $this->warehouse->name ?? null,
            'warehouse_id' => $this->warehouse_id,
            'currency' => $currencyCode,
            'category_name' => $this->expense_category->name ?? null,
            'category_id' => $this->expense_category_id,
            'money_account_id' => $this->money_account_id,
        ];
    }
}
