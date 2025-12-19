<?php

namespace App\Http\Resources;

use App\Models\SaleReturn;
use App\Models\MoneyAccount;
use App\Models\PeopleStatement;
use App\Services\DateFormatter;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\Log;
use App\Models\MoneyAccountStatement;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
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
        $salereturn_id = null;
        $sale_has_return = "";
        if (SaleReturn::where('sale_id', $this->id)->whereNull('deleted_at')->exists()) {
            $salereturn = SaleReturn::where('sale_id', $this->id)->whereNull('deleted_at')->first();
            $salereturn_id = $salereturn->id;
            $sale_has_return = 'yes';
        } else {
            $sale_has_return = 'no';
        }

        $payments = MoneyAccountStatement::where('record_id', $this->id)
            ->where('type', 'sale_payment')
            ->get();
            
        $paymentInDifferentCurrencies = [];
        foreach ($payments as $payment) {
            $currency_id = $payment->currency_id;
            if (!isset($paymentInDifferentCurrencies[$currency_id])) {
                $paymentInDifferentCurrencies[$currency_id] = 0;
            }
            $paymentInDifferentCurrencies[$currency_id] += $payment->amount;
        }
        $paymentInDifferentCurrenciesFormatted = [];
        foreach ($paymentInDifferentCurrencies as $currency_id => $amount) {
            $currencyCode = CurrencyService::getStoredCurrency($currency_id);
            $formattedAmount = number_format($amount, 2);
            $paymentInDifferentCurrenciesFormatted[] = "{$formattedAmount}{$currencyCode}";
        }
        return [
            'id' => $this->id,
            'date' => $formatedDate,
            'Ref' => $this->Ref,
            'created_by' => $this->user->username,
            'statut' => $this->statut,
            'shipping_status' => $this->shipping_status,
            'discount' => $this->discount . ' ' . $currencyCode,
            'shipping' => $this->shipping . ' ' . $currencyCode,
            'warehouse_name' => $this->warehouse->name ?? null,
            'people_id' => $this->people_id,
            'currency' => $this->currency_id,
            'currency_id' => $this->currency_id,
            'currency_rate' => $this->rate,
            'client_name' => $this->people->name ?? null,
            'client_email' => $this->people->email ?? null,
            'client_tele' => $this->people->phone ?? null,
            'custom_bill_number' => $this->custom_bill_number,
            'client_adr' => $this->people->address ?? null,
            'GrandTotal' => number_format($this->GrandTotal, 2) . ' ' . $currencyCode,
            'paid_amount' => number_format($this->Salepaid_amount, 2) . ' ' . $currencyCode,
            'only_GrandTotal' => number_format($this->GrandTotal, 2),
            'only_paid_amount' => number_format($this->paid_amount, 2),
            'status' => $this->payment_statut,
            'salereturn_id' => $salereturn_id,
            'sale_has_return' => $sale_has_return,
            'formattedAmount' => !empty($paymentInDifferentCurrenciesFormatted) ? implode(' | ', $paymentInDifferentCurrenciesFormatted) : '',
        ];
    }
}
