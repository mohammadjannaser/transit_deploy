<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    protected $fillable = [
        'product_id', 'code', 'name', 'qty','price','cost','price_currency_id','currency_id','moving_avg_cost'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'qty' => 'double',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}


