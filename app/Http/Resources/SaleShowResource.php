<?php

namespace App\Http\Resources;

use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Currency;
use App\Models\SaleReturn;
use App\Models\ProductVariant;
use App\Services\DateFormatter;
use App\Services\CurrencyService;
use App\Models\ProductUniqueNumber;
use App\Services\UniqIdentifierService;
use App\Models\ProductUniqueNumberOperation;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleShowResource extends JsonResource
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
        $salereturn_id = null;
        $sale_has_return = "no";
        if (SaleReturn::where('sale_id', $this->id)->whereNull('deleted_at')->exists()) {
            $sellReturn = SaleReturn::where('sale_id', $this->id)->whereNull('deleted_at')->first();
            $salereturn_id = $sellReturn->id;
            $sale_has_return = 'yes';
        } else {
            $sale_has_return = 'no';
        }
        // dd($this->details);

         // map through $Purchase_data['details'] and ignore the products if the type is COMBO_SUB
        $this->details = $this->details->filter(function ($detail) {
            return $detail->combo_type !== ComboType::COMBO_SUB;
        });


        $details = $this->details->map(function ($detail) {

            $others = json_decode($detail->others);
            $label_other_label = [];

            foreach ($others as $key => $item) {
                $label_other_label[] = $item->label;
            }
          
            $unit = null;
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }
            $code = null;
            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();
                $code = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $code = $detail['product']['code'];
            }
            $DiscountNet = 0;
            $Net_price = 0;
            $taxe = 0;
            if ($detail->discount_method === 'fixed') {
                $DiscountNet = $detail->discount;
            } else {
                if ($detail->price + $detail->discount == 0){
                    $DiscountNet = 0;
                }
                else {
                    $DiscountNet = $detail->discount / ($detail->price + $detail->discount) * 100;
                }
               
            }

            $Net_price = $detail->price - $DiscountNet;
            
            $is_unique_product_identifier_set = $detail['product']['is_unique_product_identifier_set'];


            if ($is_unique_product_identifier_set) {
                $identifiers = UniqIdentifierService::fetchUniqueIdentifiers('sale',$detail->id);
            } else {
                $identifiers = [];
            }
            return [
                'Unit_price' => $detail->price,
                'discount' => $detail->discount,
                'currency' => Currency::find($detail->currency_id)->code,
                'quantity' => $detail->quantity,
                'total' => $detail->total,
                'name' => $detail->product->name ?? null,
                'type_product' => $detail->product->type_product ?? null,
                'warehouse_name' => $detail->warehouse->name ?? null,
                'price' => $detail->price,
                'unit_sale' => $unit->ShortName,
                'others' => $others,
                'is_unique_product_identifier_set' => $is_unique_product_identifier_set,
                'unit' => $unit,
                'code' => $code,
                'DiscountNet' => $DiscountNet,
                'identifiers' => $identifiers,
                'Net_price' => $Net_price,
                'discount_symbol' => $detail->discount_symbol,
                'taxe' => $taxe,
                'label_other_label' => $label_other_label,
                'combo_type' => $detail->combo_type,

            ];
        });
        return [
            'sale' => [
                'salereturn_id' => $salereturn_id,
                'sale_has_return' => $sale_has_return,
                'Ref' => $this->Ref,
                'date' => $this->date_time ?? $formatedDate,
                'note' => $this->notes,
                'statut' => $this->statut,
                'warehouse' => $this->warehouse->name ?? null,
                'discount' => $this->discount,
                'discount_symbol' => $this->discount_symbol,
                'shipping' => $this->shipping,
                'tax_rate' => $this->tax_rate,
                'TaxNet' => $this->TaxNet,
                'currency' => CurrencyService::getStoredCurrency($this->currency_id),
                'client_name' => $this->people ? $this->people->name : null,
                'client_phone' => $this->people ? $this->people->phone : null,
                'client_adr' => $this->people ? $this->people->address : null,
                'client_email' => $this->people ? $this->people->email : null,
                'GrandTotal' => number_format($this->GrandTotal, 2),
                'paid_amount' => number_format($this->paid_amount, 2),
                'payment_status' => $this->payment_statut,
                'customeBillNumber' => $this->custom_bill_number,

            ],
            'details' => $details
        ];
    }


}
