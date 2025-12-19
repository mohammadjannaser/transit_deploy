<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Unit;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\SaleDetail;
use App\Services\ProductService;
use App\Services\CurrencyService;
use App\Services\DiscountService;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{

    protected $table = 'sale_details';
    
    protected $fillable = [
        'id', 'date', 'sale_id','sale_unit_id', 'quantity', 'product_id', 'total', 'product_variant_id','warehouse_id','discount_symbol',
        'price', 'TaxNet', 'discount', 'discount_method', 'tax_method' ,'currency_id' , 
        'total_in_base_currency','is_service', 'others','total_cost','profit','combo_type'
    ];

    protected $casts = [
        'id' => 'integer',
        'total' => 'double',
        'quantity' => 'double',
        'sale_id' => 'integer',
        'warehouse_id' => 'integer',
        'sale_unit_id' => 'integer',
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
        'price' => 'double',
        'TaxNet' => 'double',
        'discount' => 'double',
    ];

    public function sale()
    {
        return $this->belongsTo('App\Models\Sale');
    }
    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }
    public function serviceProduct()
    {
        return $this->belongsTo(ServiceProduct::class,'product_id');
    }

    private function prepareSaleData($model,$comboProduct)
    {
        $product = Product::find($model->product_id);
        $rate = Currency::where('id', $model->currency_id)->value('rate');
        $unit = Unit::where('id', $model->sale_unit_id)->first();

 
        $data = [
            'date' => Carbon::now(),
            'sale_id' => $model->sale_id,
            'sale_unit_id' => $model->sale_unit_id,
            'warehouse_id' => $model->warehouse_id,
            'unit_name' => $unit->name ?? null,
            'unit_operator_value' => $unit->operator_value ?? null,
            'unit_operator' => $unit->operator ?? null,
            'quantity' => $model->quantity * $comboProduct->quantity,
            'price' => $model->price * $comboProduct->price_percentage / 100,
            'TaxNet' => $model->TaxNet,
            'tax_method' => $model->tax_method,
            'discount_symbol' => $model->discount_symbol,
            'discount_method' => $model->discount_method,
            'discount' => $model->discount * $comboProduct->price_percentage / 100,
            'product_id' => $comboProduct->product_id,
            'product_variant_id' => $model->product_variant_id,
            'total' => $model->total * $comboProduct->price_percentage / 100 * $comboProduct->quantity,
            'purchase_details_id' => null,
            'others' => $model->others,
            'combo_type' =>  ComboType::COMBO_SUB,
            
            'currency_id' => $model->currency_id,
            'total_in_base_currency' => CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                $model->total * $comboProduct->price_percentage / 100 * $comboProduct->quantity, 
                $model->currency_id,
                Currency::where('base_currency', '=', true)->first()->id
            )
        ];

        $profitAndTotalCost = ProductService::saleDetailProfit(
            $data['product_id'],
            $data['product_variant_id'],
            $data['quantity'],
            $data['total'],
            $data['currency_id']
        );

        $data['profit'] = $profitAndTotalCost['profit'];
        $data['total_cost'] = $profitAndTotalCost['total_cost'];

        return $data;
    }


    public function prepareData($sale,$value,$profitAndTotalCost)
    {
        $unit = Unit::where('id', $value['sale_unit_id'])->first();

        if(!array_key_exists('discountSymbolDetail', $value)){
            $value['discountSymbolDetail'] = "%";
        }
        $discount_method = $value['discountSymbolDetail'] == '%' ? 'percentage' : 'fixed';

        $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);

        if (isset($value['price_currency_id']) && $value['price_currency_id'] != null) {
            $value['currency_id'] = $value['price_currency_id'];
        }
   
        $data = [
            'date' => Carbon::now(),
            'sale_id' => $sale->id,
            'sale_unit_id' => $value['sale_unit_id'],
            'warehouse_id' => $value['warehouse_id'] ?? $sale->warehouse_id,
            'unit_name' => $unit->name ?? null,
            'unit_operator_value' => $unit->operator_value ?? null,
            'unit_operator' => $unit->operator ?? null,
            'quantity' => $value['quantity'],
            'price' => $value['Net_price'],
            'TaxNet' => $value['tax_percent'],
            'tax_method' => $value['tax_method'],
            'discount_symbol' => $value['discountSymbolDetail'],
            'discount_method' => $discount_method,
            'discount' => DiscountService::setDiscount($value['subtotal'],$value['DiscountNet'],$discount_method) * $value['quantity'],
            'product_id' => $value['product_id'],
            'product_variant_id' => $value['product_variant_id'],
            'total' => $value['subtotal'],
            'profit' => $profitAndTotalCost['profit'],
            'total_cost' => $profitAndTotalCost['total_cost'],
            'purchase_details_id' => null,
            'others' => json_encode($value['other_columns'], JSON_UNESCAPED_UNICODE),
            'combo_type' => $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,
            
            'currency_id' => $value['currency_id'],
            'total_in_base_currency' => CurrencyService::convertFromOneCurrencyToAnotherCurrency(
                $value['subtotal'], 
                $value['currency_id'], 
                Currency::where('base_currency', '=', true)->first()->id
            )
        ];
      

        return $data;
    }


    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            $product = Product::find($model->product_id);
            
            // Check if the Product type is combo then insert the combo products
            if ($product->type_product == 'combo') {
                
                foreach ($product->comboProducts as $comboProduct) {
                    $data = self::prepareSaleData($model, $comboProduct);
                    SaleDetail::create($data);
                }
            }
        });

        static::updated(function ($model) {
            
            $product = Product::find($model->product_id);

            // Check if the Product type is combo then update the combo products
            if ($product->type_product == 'combo') {
             
                foreach ($product->comboProducts as $comboProduct) {

                    $data = self::prepareSaleData($model, $comboProduct);
                    
                    self::where('sale_id', $model->sale_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB)->update($data);
                }
            }

           
        });

        static::deleted(function ($model) {
            
            $product = Product::find($model->product_id);

            // Check if the Product type is combo then delete the combo products
            if ($product->type_product == 'combo') {
                
                foreach ($product->comboProducts as $comboProduct) {
                    self::where('sale_id', $model->sale_id)->where('product_id',$comboProduct->product_id)
                    ->where('combo_type',ComboType::COMBO_SUB) ->delete();
                }
            }

        });
    }
}
