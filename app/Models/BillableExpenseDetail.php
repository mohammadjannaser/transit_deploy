<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class 
BillableExpenseDetail extends Model
{
    use HasFactory;
    protected $fillable = ['expense_product_id', 'unit', 'cost', 'quantity', 'billable_expense_id','sub_total'];
    public function billableExpense()
    {
        return $this->belongsTo('App\Models\BillableExpense');
    }

    public function expenseProduct()
    {
        return $this->belongsTo('App\Models\ExpenseProduct');
    }
}
