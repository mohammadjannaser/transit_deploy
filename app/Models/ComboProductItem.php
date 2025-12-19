<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComboProductItem extends Model
{
    use HasFactory;

    protected $table = 'combo_product_items';

    // Disable auto-incrementing since there is no `id` column
    public $incrementing = false;

    // Define the primary key as a composite key
    protected $primaryKey = null;
    

    protected $fillable = [
        'combo_product_id',
        'product_id',
        'quantity',
        'cost_percentage',
        'price_percentage',
    ];
    protected $casts = [
        'combo_product_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'integer',
        'cost_percentage' => 'double',
        'price_percentage' => 'double',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'combo_product_id');
    }

    public function comboProducts()
    {
        return $this->hasMany(Product::class, 'id', 'product_id');
    }

}
