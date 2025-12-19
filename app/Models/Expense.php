<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date','hijri_date', 'user_id', 'expense_category_id', 'warehouse_id', 'details','user_id',
        'amount', 'Ref','currency_id', 'created_at', 'updated_at', 'deleted_at' ,'money_account_id','rate'
    ];

    protected $casts = [
        'user_id' => 'integer',
        'expense_category_id' => 'integer',
        'warehouse_id' => 'integer',
        'amount' => 'double',
    ];

    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }

    public function expense_category()
    {
        return $this->belongsTo('App\Models\ExpenseCategory');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\ExpenseCategory', 'expense_category_id');
    }

    
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    public function scopeFilter($query, $request, $columns, $param)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('date', 'LIKE', "%{$search}%")
                ->orWhere('details', 'LIKE', "%{$search}%")
                ->orWhereHas('expense_category', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('warehouse', function ($q) use ($search) {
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

    

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->Ref = 'EXP_' . (self::max('id') + 1111);
        });
    }
}
