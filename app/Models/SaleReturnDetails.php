<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\SaleReturn;
use App\Services\ProductService;
use Illuminate\Database\Eloquent\Model;

class SaleReturnDetails extends Model
{

    protected $table = 'sale_return_details';
    
    protected $fillable = [
        'id', 'product_id', 'sale_return_id','sale_unit_id', 'total', 'quantity', 'product_variant_id','warehouse_id',
        'price', 'TaxNet', 'discount', 'discount_method', 'tax_method','currency_id','shasi_number','engine_number',
        'total_loss',
        'sale_detail_id',
        'combo_type',
    ];

    protected $casts = [
        'total' => 'double',
        'quantity' => 'double',
        'sale_return_id' => 'integer',
        'product_id' => 'integer',
        'sale_unit_id' => 'integer',
        'product_variant_id' => 'integer',
        'price' => 'double',
        'TaxNet' => 'double',
        'discount' => 'double',
    ];

    public function SaleReturn()
    {
        return $this->belongsTo('App\Models\SaleReturn');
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
              
                    self::where('sale_return_id', $model->sale_return_id)->where('product_id',$comboProduct->product_id)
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
                    self::where('sale_return_id', $model->sale_return_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->delete();
                }
            }

        });
    }

    private function prepareDetails($model,$comboProduct)
    {
        $product = Product::find($model->product_id);

        $unit = Unit::where('id', $model->purchase_unit_id)->first();

        $saleID = SaleReturn::where('id', $model->sale_return_id)->first()->sale_id;

        $total_loss = ProductService::calculateLoss(
            $saleID,
            $model->product_id,
            $model->quantity * $comboProduct->quantity,
            $model->product_variant_id,
        );

         $data = [
            'sale_return_id' => $model->sale_return_id,
            'currency_id' => $model->currency_id,
            'warehouse_id' => $model->warehouse_id,
            'quantity' => $model['quantity'] * $comboProduct->quantity,
            'price' => $model['price'] * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'sale_unit_id' => $model['sale_unit_id'],
            'unit_name' => $unit->name ?? null,
            'unit_operator_value' => $unit->operator_value ?? null,
            'unit_operator' => $unit->operator ?? null,
            'TaxNet' => $model['TaxNet'],
            'tax_method' => $model['tax_method'],
            'discount' => $model['discount'] * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'discount_method' => $model['discount_method'],
            'product_id' => $comboProduct->product_id,
            'product_variant_id' => $comboProduct->product_variant_id,
            'total' => $model['total'] * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'total_loss' => $total_loss,
            'sale_detail_id' => $model['sale_detail_id'],
            'created_at' => Carbon::now(),
            'combo_type' =>  ComboType::COMBO_SUB,
        ];

        return $data;

    }

}
