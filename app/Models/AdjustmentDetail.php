<?php

namespace App\Models;

use App\Enum\ComboType;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class AdjustmentDetail extends Model
{

    protected $table = 'adjustment_details';

    protected $fillable = [
        'id', 'product_id', 'adjustment_id', 'quantity', 'type', 'product_variant_id','combo_type',
    ];

    protected $casts = [
        'adjustment_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'double',
        'product_variant_id' => 'integer',
    ];

    public function adjustment()
    {
        return $this->belongsTo('App\Models\Adjustment');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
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
              
                    self::where('adjustment_id', $model->adjustment_id)->where('product_id',$comboProduct->product_id)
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
                    self::where('adjustment_id', $model->adjustment_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->delete();
                }
            }

        });
    }

    private function prepareDetails($model,$comboProduct)
    {
        $product = Product::find($model->product_id);

        $data = [
            'adjustment_id' => $model->adjustment_id,
            'quantity' => $model['quantity'] * $comboProduct->quantity,
            'product_id' => $comboProduct->product_id,
            'product_variant_id' => $comboProduct->product_variant_id,
            'type' => $model['type'],
            'combo_type' => ComboType::COMBO_SUB,
        ];

        return $data;

    }

}
