<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    protected $dates = ['deleted_at'];

    protected $guarded = [
      'id'
    ];

    protected $casts = [
        'GrandTotal' => 'double',
        'user_id' => 'integer',
        'client_id' => 'integer',
        'people_id' => 'integer',
        'sale_id' => 'integer',
        'warehouse_id' => 'integer',
        'discount' => 'double',
        'shipping' => 'double',
        'TaxNet' => 'double',
        'tax_rate' => 'double',
        'paid_amount' => 'double',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function details()
    {
        return $this->hasMany('App\Models\SaleReturnDetails');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }

    public function moneyAccount()
    {
        return $this->belongsTo('App\Models\MoneyAccount');
    }
    public function client()
    {
        return $this->belongsTo('App\Models\Client');
    }
    public function people()
    {
        return $this->belongsTo('App\Models\People');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }

    public function sale()
    {
        return $this->belongsTo('App\Models\Sale');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }
    public function scopeFilter($query, $request, $columns=null, $param=null)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('statut', 'LIKE', "%{$search}%")
                ->orWhere('GrandTotal', 'LIKE', "%{$search}%")
                ->orWhere('payment_statut', $search)
                ->orWhereHas('people', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                }) ->orWhere(function ($query) use ($request) {
                    return $query->whereHas('sale', function ($q) use ($request) {
                        $q->where('Ref', 'LIKE', "%{$request->search}%");
                    });
                })
                ->orWhereHas('warehouse', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
        });
if($columns){

    foreach ($columns as $index => $column) {
        $query->when($request->filled($column), function ($query) use ($column, $param, $index, $request) {
            $operation = $param[$index] ?? '=';
            $value = $request->input($column);
            $query->where($column, $operation, $value);
        });
    }
}

        return $query;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->Ref = 'RT_' . (self::max('id') + 1111);
        });
    }
}
