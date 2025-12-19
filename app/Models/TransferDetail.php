<?php

namespace App\Models;

use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class TransferDetail extends Model
{
    protected $table = 'transfer_details';

    protected $fillable = [
        'id', 'transfer_id', 'quantity', 'purchase_unit_id', 'product_id', 'total', 'product_variant_id',
        'cost', 'TaxNet', 'discount', 'discount_method', 'tax_method','currency_id','combo_type',
    ];

    protected $casts = [
        'total' => 'double',
        'cost' => 'double',
        'TaxNet' => 'double',
        'discount' => 'double',
        'quantity' => 'double',
        'transfer_id' => 'integer',
        'currency_id' => 'integer', 
        'purchase_unit_id' => 'integer',
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    public function transfer()
    {
        return $this->belongsTo('App\Models\Transfer');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            $product = Product::find($model->product_id);
            
            // Check if the Product type is combo then insert the combo products
            if ($product->type_product == 'combo') {
                foreach ($product->comboProducts as $comboProduct) {        
                    $preparedData = self::prepareDetails($model, $comboProduct);
                    self::create($preparedData);
                }
            }

        });


        static::updated(function ($model) {
            // Perform actions before updating a purchase detail
  
            $product = Product::find($model->product_id);

            // Check if the Product type is combo then update the combo products
            if ($product->type_product == 'combo') {
                foreach ($product->comboProducts as $comboProduct) {
                    // Prepare the data for the combo product
                    $preparedData = self::prepareDetails($model, $comboProduct);
              
                    self::where('transfer_id', $model->transfer_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->update($preparedData);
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
                    self::where('transfer_id', $model->transfer_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->delete();
                }
            }

        });
    }

    private function prepareDetails($model,$comboProduct)
    {
        $product = Product::find($model->product_id);

        $unit = Unit::where('id', $model->purchase_unit_id)->first();

        $data = [
            'transfer_id' => $model->transfer_id,
            'quantity' => $model['quantity'] * $comboProduct->quantity,
            'purchase_unit_id' => $model['purchase_unit_id'],
            'product_id' => $comboProduct->product_id,
            'product_variant_id' => $comboProduct->product_variant_id,
            'cost' => $model['cost'] * $comboProduct->cost_percentage / 100 * $comboProduct->quantity,
            'TaxNet' => $model['TaxNet'],
            'tax_method' => $model['tax_method'],
            'discount' => $model['discount'] * $comboProduct->cost_percentage / 100 * $comboProduct->quantity,
            'discount_method' => $model['discount_Method'],
            'total' => $model['total'] * $comboProduct->cost_percentage / 100 * $comboProduct->quantity,
            'currency_id' => $model['currency_id'] ?? $Trans['currency_id'],
            'combo_type' => ComboType::COMBO_SUB,
        ];

        return $data;

    }


}
