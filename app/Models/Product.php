<?php

namespace App\Models;

use App\Models\Currency;
use App\Models\Warehouse;
use App\Models\ProductVariant;
use App\Models\ComboProductItem;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'code', 'Type_barcode', 'name', 'cost', 'price', 'unit_id', 'unit_sale_id', 'unit_purchase_id',
        'stock_alert', 'category_id', 'sub_category_id', 'is_variant','is_imei','moving_avg_cost',
        'tax_method', 'image', 'brand_id', 'is_active', 'note' ,'net_cost_in_base_currency', 'net_price_in_base_currency' 
        ,'averageCost' ,'is_expire_date'
        ,'is_manufacture_date',
        'manufacture_date','location','generic_name','expire_alert','expiry_date','batch_no','is_batch_no_set',
    'price_currency_id'
    ];
    protected $casts = [
        'category_id' => 'integer',
        'price_currency_id' => 'integer',
        'is_unique_product_identifier_set' => 'integer',
        'sub_category_id' => 'integer',
        'unit_id' => 'integer',
        'unit_sale_id' => 'integer',
        'unit_purchase_id' => 'integer',
        'is_variant' => 'integer',
        'is_imei' => 'integer',
        'brand_id' => 'integer',
        'is_active' => 'integer',
        'cost' => 'double',
        'price' => 'double',
        'stock_alert' => 'double',
        'TaxNet' => 'double',
        'generic_name'=>'string',
    ];

    // Mutator for is_variant
    public function setIsVariantAttribute($value)
    {
        $this->attributes['is_variant'] = $value === 'true' ? 1 : 0;
    }

    public function setIsExpireDateAttribute($value)
    {
        $this->attributes['is_expire_date'] = $value === 'true' ? 1 : 0;
    }

    public function setIsManufactureDateAttribute($value)
    {
        $this->attributes['is_manufacture_date'] = $value === 'true' ? 1 : 0;
    }  

    public function setIsBatchNoSetAttribute($value)
    {
        $this->attributes['is_batch_no_set'] = $value === 'true' ? 1 : 0;
    }

    public function setIsUniqueProductIdentifierSetAttribute($value)
    {
        $this->attributes['is_unique_product_identifier_set'] = $value === 'true' ? 1 : 0;
    }

    public function setNotSellingAttribute($value)
    {
        $this->attributes['not_selling'] = $value === 'true' ? 1 : 0;
    }


    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function ProductVariant()
    {
        return $this->belongsTo('App\Models\ProductVariant');
    }

    public function PurchaseDetail()
    {
        return $this->belongsTo('App\Models\PurchaseDetail');
    }

    public function SaleDetail()
    {
        return $this->belongsTo('App\Models\SaleDetail');
    }

    public function QuotationDetail()
    {
        return $this->belongsTo('App\Models\QuotationDetail');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function unit()
    {
        return $this->belongsTo('App\Models\Unit', 'unit_id');
    }

    //added becuase column name in transfer is incorrect 
    public function purchaseUnit()
    {
        return $this->belongsTo('App\Models\Unit', 'purchase_unit_id');
    }
    public function unitPurchase()
    {
        return $this->belongsTo('App\Models\Unit', 'unit_purchase_id');
    }

    public function unitSale()
    {
        return $this->belongsTo('App\Models\Unit', 'unit_sale_id');
    }

    public function brand()
    {
        return $this->belongsTo('App\Models\Brand');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }
    public function priceCurrency()
    {
        return $this->belongsTo(Currency::class,'price_currency_id');
    }
    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'product_warehouse', 'product_id', 'warehouse_id')->withPivot('qte');
    }
    
    public function scopeFilter($query, $request, $columns, $param)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('code', 'LIKE', "%{$search}%")
                ->orWhereHas('category', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('brand', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
        });

        foreach ($columns as $index => $column) {
            $query->when($request->filled($column), function ($query) use ($column, $param, $index, $request) {
                $operation = $param[$index] ?? '=';
                $value = $request->input($column);
                $query->where($column, $operation, $value);
            });
        }

        return $query;
    }

    public function comboProducts()
    {
        return $this->hasMany(ComboProductItem::class, 'combo_product_id', 'id');
    }

    public function relatedProducts()
    {
        return $this->hasManyThrough(
            Product::class, // The final model you want to access
            ComboProductItem::class, // The intermediate model
            'combo_product_id', // Foreign key on ComboProductItem (local key in Product)
            'id', // Foreign key on Product (target model)
            'id', // Local key on Product (current model)
            'product_id' // Local key on ComboProductItem (intermediate model)
        );
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            // Perform actions before creating a product
            $product->net_cost_in_base_currency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($product['cost'], $product['currency_id'],
             Currency::where('base_currency', '=', true)->first()->id);

            $product->net_price_in_base_currency = CurrencyService::convertFromOneCurrencyToAnotherCurrency($product['price'], $product['price_currency_id'], 
            Currency::where('base_currency', '=', true)->first()->id);
                
        });

        static::created(function ($model) {
            // Perform actions after creating a product

        });

        static::deleting(function ($product) {
            
        });
    }
}
