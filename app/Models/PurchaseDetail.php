<?php

namespace App\Models;

use Carbon\Carbon;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Currency;
use App\Models\ProductVariant;
use App\Services\ProductService;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{

    protected $table = 'purchase_details';

    protected $fillable = [
        'id', 'purchase_id','purchase_unit_id', 'quantity', 
        'product_id', 'total', 'product_variant_id','warehouse_id','rate','discount_symbol',
        'cost','total_cost', 
        'TaxNet', 'discount', 
        'discount_method', 
        'tax_method',
        'unit_name',
        'unit_operator_value',
        'unit_operator',
        'created_at','batch_no', 'currency_id',
        'net_cost_in_base_currency' ,'combo_type'
    ];
    public $timestamps = true;


    protected $casts = [
        'total' => 'double',
        'cost' => 'double',
        'TaxNet' => 'double',
        'discount' => 'double',
        'quantity' => 'double',
        'purchase_id' => 'integer',
        'purchase_unit_id' => 'integer',
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
    ];





    public function purchase()
    {
        return $this->belongsTo('App\Models\Purchase');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }
    public function serviceProduct()
    {
        return $this->belongsTo('App\Models\ServiceProduct');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {

            $product = Product::find($model->product_id);
            
            // Check if the Product type is combo then insert the combo products
            if ($product->type_product == 'combo') {
                foreach ($product->comboProducts as $comboProduct) {
                    $purchaseData = self::preparePurchaseData($model, $comboProduct);
                    self::create($purchaseData);
                    self::updateComboProductItems($model, $comboProduct);
                }
            }

        });


        static::updated(function ($model) {

            $product = Product::find($model->product_id);

            // Check if the Product type is combo then update the combo products
            if ($product->type_product == 'combo') {
                $comboProducts = $product->comboProducts;
                foreach ($comboProducts as $comboProduct) {
                    $preparedData = self::preparePurchaseData($model, $comboProduct);
                    // Update the combo product
                 
                    self::where('purchase_id', $model->purchase_id) ->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->update($preparedData);
                    self::updateComboProductItems($model, $comboProduct);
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
                
                    self::where('purchase_id', $model->purchase_id) ->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB) ->delete();

                    self::updateComboProductItems($model, $comboProduct);
                }
            }


        });
    }



    private function preparePurchaseData($purchaseDetail,$comboProduct)
    {
        $product = Product::find($purchaseDetail->product_id);

        $rate = Currency::where('id', $purchaseDetail->currency_id)->value('rate');


        $net_cost_in_base_currency = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                    $purchaseDetail->cost * $comboProduct->cost_percentage / 100,
                    $purchaseDetail->currency_id, 
                    Currency::where('base_currency', '=', true)->first()->id
        );


        return $orderDetails = [
                'purchase_id' => $purchaseDetail->purchase_id,
                'warehouse_id' => $purchaseDetail->warehouse_id,
                'discount_symbol' => $purchaseDetail->discount_symbol,
                // Calculate the quantity based on combo product
                'quantity' => $purchaseDetail->quantity * $comboProduct->quantity,
                // Calculate the cost based on combo product
                'cost' => $purchaseDetail->cost * $comboProduct->cost_percentage / 100,
                'purchase_unit_id' => $product->unit_purchase_id,
                'unit_name' => Unit::find($product->unit_purchase_id)->name,
                'unit_operator_value' => Unit::find($product->unit_purchase_id)->operator_value,
                'unit_operator' => Unit::find($product->unit_purchase_id)->operator,
                'TaxNet' =>     $purchaseDetail->TaxNet,
                'tax_method' => $purchaseDetail->tax_method,
                'discount' => $purchaseDetail->discount * $comboProduct->cost_percentage / 100,
                'discount_method' => $purchaseDetail->discount_method,
                'expiry_date' =>  null,
                'batch_no' =>  null,
                'product_id' => $comboProduct->product_id,
                'product_variant_id' => null,
                'total_cost' => $purchaseDetail->total_cost * $comboProduct->cost_percentage / 100,
                'total' => $purchaseDetail->total * $comboProduct->cost_percentage / 100 * $comboProduct->quantity,
                'rate' => $rate,
                'created_at' => Carbon::now(),
                'currency_id' => $purchaseDetail->currency_id,
                'net_cost_in_base_currency' => $net_cost_in_base_currency,
                'combo_type'    => ComboType::COMBO_SUB,
                
            ];
    }

    public function updateComboProductItems($model, $comboProduct)
    {

        $need_to_update_product = Product::find($comboProduct->product_id);

        $productUnitId = Product::where('id', $comboProduct->product_id)->value('unit_id');
        $purchaseUnit = Unit::find($model->purchase_unit_id);

        // dd($model);

        $cost_to_be_update = CurrencyService::convertFromOneCurrencyToAnotherCurrency(
            $model->cost * $comboProduct->cost_percentage / 100,
            $model->currency_id,
            $need_to_update_product->currency_id
        );

        $need_to_update_product->cost = ($productUnitId !== $model->purchase_unit_id)
            ? ($cost_to_be_update * $purchaseUnit->operator_value)
            : $cost_to_be_update;

        $baseComboProduct = Product::find($comboProduct->combo_product_id);

        if($baseComboProduct)
        {
            $need_to_update_product->price = $baseComboProduct->price * $comboProduct->price_percentage / 100;
        }

        // Set the product average cost
        $productAvgCost = ProductService::averageCost($comboProduct->product_id);   
        $need_to_update_product->averageCost = $productAvgCost;

        // Set the product moving average cost
        $need_to_update_product->moving_avg_cost = ProductService::movingAvgCost($comboProduct->product_id);

        $need_to_update_product->save();
    }


   
}
