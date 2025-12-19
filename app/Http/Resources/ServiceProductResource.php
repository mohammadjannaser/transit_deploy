<?php

namespace App\Http\Resources;

use App\Models\Currency;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $currencies = Currency::whereNull('deleted_at')->get();
        $product_data_price_currency = $this->currency_id;

        $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($product_data_price_currency) {
            return $currency['id'] == $product_data_price_currency;
        });

        $priceIndex = key($filteredCurrencyPrice);
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => number_format($this->price,2),
            'currency_id' => $this->currency_id,
            'price_currency_id' => $this->currency_id,
            'added_by' => $this->user->firstname,
            'currentUnits' => [],
            'currency' =>
                [
                    'id' => $this->currency->id ?? null,
                    'code' => $this->currency->code ?? null,
                    'rate' => $this->currency->rate ?? null,
                ],
            'currentIndexPrice' => $priceIndex,
            'currencies' => $currencies,
            'brand' => "",
            'barcode' => 'service',
            'Type_barcode' => "",
            'unitSale' => "",
            'unitPurchase' => "",
            'is_service' => true,
            'Net_price' => "",
            'price_currency' => "",
            'qte_sale' => "",
            'qte_purchase' => "",
            'product_variant_id' => "",
            'Variant' => "",
            'code' => 'service',
            'stock' => "",
            'tax_method' => '',
            'fix_stock' => "",
            'Unit_cost' => '',
            'fix_cost' => '',
            'Unit_price' => $this->price,
            'fix_price' => $this->price,
            'average_cost' => '',
            'tax_percent' => '',
        ];
    }
}
