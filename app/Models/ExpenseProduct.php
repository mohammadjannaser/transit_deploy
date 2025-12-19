<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseProduct extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'unit'];
    protected $dates = ['deleted_at'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function expenseWarehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'product_expense_warehouses', 'expense_product_id', 'warehouse_id')->withPivot('quantity');
    }
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }
        $query->where('name', 'like', '%' . $search . '%');
    }
}
