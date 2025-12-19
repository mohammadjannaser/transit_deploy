<?php

namespace App\Http\Resources;

use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\ProductVariant;
use App\Models\PurchaseReturn;
use App\Services\DateFormatter;
use App\Services\CurrencyService;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Auth;
use App\Services\UniqIdentifierService;
use App\Models\ProductUniqueNumberOperation;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseShowResource extends JsonResource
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
        $setting = Setting::where('deleted_at', '=', null)->first();
        $purchasereturn_id = null;
        $purchase_has_return = "no";
        if (PurchaseReturn::where('purchase_id', $this->id)->whereNull('deleted_at')->exists()) {
            $PurchaseReturn = PurchaseReturn::where('purchase_id', $this->id)->whereNull('deleted_at')->first();
            $purchasereturn_id = $PurchaseReturn->id;
            $purchase_has_return = 'yes';
        } else {
            $purchase_has_return = 'no';
        }

        

        $this->details = $this->details->filter(function ($detail) {
            return $detail->combo_type !== ComboType::COMBO_SUB;
        });

        $details = $this->details->map(function ($detail) use ($setting) {

            $unit = null;
            if ($detail->purchase_unit_id !== null) {
                $unit = Unit::where('id', $detail->purchase_unit_id)->first();
            } else {
                $product_unit_purchase_id = Product::with('unitPurchase')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_purchase_id['unitPurchase']->id)->first();
            }
            $code = null;
            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();
                $code = $productsVariants->name . '-' . $detail['product']['code'];
            } else {
                $code = $detail['product']['code'];
            }
            $currency = Currency::find($detail->currency_id)->code;
       
            $is_manufactureDate_set = null;
            $is_expiryDate_set = null;
            if (isset($detail['product']['manufacture_date'])) {
                $is_manufactureDate_set = $setting->is_manufactureDate_set;
            } else {
                $is_manufactureDate_set = isset($detail['product']['expiry_date']);
            }
            if (isset($detail['product']['expiry_date'])) {
                $is_expiryDate_set = $setting->is_expiryDate_set;
            } else {
                $is_expiryDate_set = isset($detail['product']['expiry_date']);
            }
            $DiscountNet = 0;
            if ($detail->discount_method == '2') {
                $DiscountNet = $detail->discount;
            } else {
                $DiscountNet = $detail->cost * $detail->discount / 100;
            }
            $tax_cost = $detail->TaxNet * (($detail->cost - $DiscountNet) / 100);
            $taxe = 0;
            $Net_cost = 0;
            if ($detail->tax_method == '1') {

                $Net_cost = $detail->cost - $DiscountNet;
                $taxe = $tax_cost;
            } else {
                $Net_cost = ($detail->cost - $DiscountNet) / (($detail->TaxNet / 100) + 1);
                $taxe = $detail->cost - $Net_cost - $DiscountNet;
            }
            $is_unique_product_identifier_set = $detail['product']['is_unique_product_identifier_set'];
      
            if ($is_unique_product_identifier_set) {
                $identifiers = UniqIdentifierService::fetchUniqueIdentifiers('purchase',$detail->id);
            } else {
                $identifiers = [];
            }
            return [
                'quantity' => $detail->quantity,
                'total' => $detail->total,
                'discount_symbol' => $detail->discount_symbol,
                'name' => $detail['product']['name'],
                'expiry_date' => $detail['product']['expiry_date'] ?? '',
                'manufacture_date' => $detail['product']['manufacture_date'] ?? '',
                'cost' => $detail->cost,
                'unit_purchase' => $unit->ShortName,
                'Unit_cost' => $detail->cost,
                'total_cost' => $detail->total_cost,
                'discount' => $detail->discount,
                'unit' => $unit,
                'code' => $code,
                'is_unique_product_identifier_set' => $is_unique_product_identifier_set,
                'identifiers' => $identifiers,
                'currency' => $currency,
                'symbol' => $currency,
                'is_manufactureDate_set' => $is_manufactureDate_set,
                'is_expiryDate_set' => $is_expiryDate_set,
                'DiscountNet' => $DiscountNet,
                'tax_cost' => $tax_cost,
                'taxe' => $taxe,
                'Net_cost' => $Net_cost,
                'combo_type' => $detail->combo_type,

            ];
        });
        return [
            'purchase' => [
                'Ref' => $this->Ref,
                'date' => $formatedDate,
                'statut' => $this->statut,
                'note' => $this->notes,
                'discount' => $this->discount,
                'discount_symbol' => $this->discount_symbol,
                'shipping' => $this->shipping,
                'tax_rate' => $this->tax_rate,
                'TaxNet' => $this->TaxNet,
                'supplier_name' => $this->people ? $this->people->name : null,
                'supplier_email' => $this->people ? $this->people->email : null,
                'supplier_phone' => $this->people ? $this->people->phone : null,
                'supplier_adr' => $this->people ? $this->people->address : null,
                'warehouse' => $this->warehouse->name,
                'currency' => CurrencyService::getStoredCurrency($this->currency_id),
                'customBillNumber' => $this->custom_bill_number,
                'GrandTotal' => number_format($this->GrandTotal, 2),
                'paid_amount' => number_format($this->paid_amount, 2),
                'payment_status' => $this->payment_statut,
                'purchasereturn_id' => $purchasereturn_id,
                'purchase_has_return' => $purchase_has_return,
            ],
            'details' => $details,

        ];
    }
}
