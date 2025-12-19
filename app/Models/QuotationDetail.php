<?php

namespace App\Models;

use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class QuotationDetail extends Model
{

    protected $table = 'quotation_details';
    
    protected $fillable = [
        'id', 'product_id', 'quotation_id','sale_unit_id', 'total', 'quantity', 'product_variant_id',
        'price', 'TaxNet','currency_id', 'discount', 'discount_method', 'tax_method','combo_type',
    ];

    protected $casts = [
        'total' => 'double',
        'quantity' => 'double',
        'price' => 'double',
        'TaxNet' => 'double',
        'discount' => 'double',
        'quotation_id' => 'integer',
        'sale_unit_id' => 'integer',
        'product_id' => 'integer',
        'currency_id' => 'integer',
        'product_variant_id' => 'integer',
    ];

    public function quotation()
    {
        return $this->belongsTo('App\Models\Quotation');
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

            // dd($model);
            Log::info('QuotationDetail created', ['model' => $model->toArray()]);
            
            // Check if the Product type is combo then insert the combo products
            if ($product->type_product == 'combo') {
                foreach ($product->comboProducts as $comboProduct) {        
                    $preparedData = self::prepareDetails($model, $comboProduct);
                    Log::info('QuotationDetail created', ['model' => $preparedData]);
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
              
                    self::where('quotation_id', $model->quotation_id)->where('product_id',$comboProduct->product_id)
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
                    self::where('quotation_id', $model->quotation_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->delete();
                }
            }

        });
    }

    private function prepareDetails($model,$comboProduct)
    {
  
        $data = [
            'quotation_id' => $model->quotation_id,
            'quantity' => $model['quantity'] * $comboProduct->quantity,
            'sale_unit_id' => $model['sale_unit_id'],
            'price' => $model['price'] * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'TaxNet' => $model['TaxNet'],
            'tax_method' => $model['tax_method'],
            'discount' => $model['discount'] * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'discount_method' => $model['discount_method'],
            'product_id' => $comboProduct->product_id,
            'product_variant_id' => $comboProduct->product_variant_id,
            'total' => $model['total'] * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'currency_id' => $model['currency_id'],
            'combo_type' => ComboType::COMBO_SUB,
        ];

        return $data;

    }

}
