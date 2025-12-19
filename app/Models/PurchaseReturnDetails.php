<?php

namespace App\Models;

use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\PurchaseReturnDetails;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturnDetails extends Model
{

    protected $table = 'purchase_return_details';
    
    protected $fillable = [
        'id', 
        'product_id', 
        'purchase_return_id',
        'purchase_unit_id', 
        'total', 'quantity', 
        'product_variant_id',
        'warehouse_id',
        'currency_id',
        'cost', 'TaxNet', 
        'discount', 'discount_method', 
        'tax_method','currency_id',
        'purchase_detail_id',
        'shasi_number',
        'engine_number',
        'combo_type',

    ];

    protected $casts = [
        'total' => 'double',
        'quantity' => 'double',
        'purchase_return_id' => 'integer',
        'purchase_unit_id' => 'integer',
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
        'cost' => 'double',
        'TaxNet' => 'double',
        'discount' => 'double',
    ];

    public function PurchaseReturn()
    {
        return $this->belongsTo('App\Models\PurchaseReturn');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            // Perform actions after a purchase detail is created

            $product = Product::find($model->product_id);
            
            // Check if the Product type is combo then insert the combo products
            if ($product->type_product == 'combo') {
                $comboProducts = $product->comboProducts;
                foreach ($comboProducts as $comboProduct) {
                    // dd($comboProduct);
                    $preparedData = self::prepareDetails($model, $comboProduct);
                    // dd($preparedData);
                    PurchaseReturnDetails::create($preparedData);
                }
            }

        });


        static::updated(function ($model) {
            // Perform actions before updating a purchase detail
  
            $product = Product::find($model->product_id);

            // Check if the Product type is combo then update the combo products
            if ($product->type_product == 'combo') {
                $comboProducts = $product->comboProducts;
                foreach ($comboProducts as $comboProduct) {
                    $preparedData = self::prepareDetails($model, $comboProduct);
              
                    PurchaseReturnDetails::where('purchase_return_id', $model->purchase_return_id)
                    ->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)
                    ->update($preparedData);
                }
            }


        });

               
        static::deleted(function ($model) {
            // Perform actions after a purchase detail is deleted
            // dd($purchaseDetail);
            $product = Product::find($model->product_id);

            // Check if the Product type is combo then delete the combo products
            if ($product->type_product == 'combo') {
                foreach ($product->comboProducts as $comboProduct) {
                    PurchaseReturnDetails::where('purchase_return_id', $model->purchase_return_id)
                    ->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)
                    ->delete();
                }
            }

        });
    }

    private function prepareDetails($model,$comboProduct)
    {
        $product = Product::find($model->product_id);

        $unit = Unit::where('id', $model->purchase_unit_id)->first();


        $data = [
            'purchase_return_id' => $model->purchase_return_id,
            'currency_id' => $model['currency_id'],
            'warehouse_id' => $model->warehouse_id,
            'quantity' => $model['quantity'] * $comboProduct->quantity,
            'cost' => $model['cost'] * $comboProduct->cost_percentage / 100,
            'purchase_unit_id' => $model['purchase_unit_id'],
            'unit_name' => $unit->name ?? null,
            'unit_operator_value' => $unit->operator_value ?? null,
            'unit_operator' => $unit->operator ?? null,
            'TaxNet' => $model['TaxNet'],
            'tax_method' => $model['tax_method'],
            'discount' => $model['discount'] * $comboProduct->cost_percentage / 100,
            'discount_method' => $model['discount_method'],
            'product_id' => $comboProduct->product_id,
            'product_variant_id' => $comboProduct->product_variant_id,
            'total' => $model['total'] * $comboProduct->cost_percentage / 100,
            'purchase_detail_id' => $model['purchase_detail_id'],
            'combo_type' =>  ComboType::COMBO_SUB,
        ];

        return $data;

    }


}
