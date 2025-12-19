<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductExpenseWarehouse extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['expense_product_id', 'warehouse_id', 'quantity'];
    protected $dates = ['deleted_at'];

    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }

    public function expenseProduct()
    {
        return $this->belongsTo('App\Models\ExpenseProduct');
    }

}
