<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'Ref',
        'GrandTotal',
        'user_id',
        'discount',
        'discount_symbol',
        'shipping',
        'money_account_id',
        'warehouse_id',
        'purchase_id',
        'notes',
        'TaxNet',
        'tax_rate',
        'statut',
        'paid_amount',
        'payment_statut',
        'currency_id',
        'rate',
        'created_at',
        'updated_at',
        'deleted_at',
        'people_id',
        'hijri_date'
    ];

    protected $casts = [
        'GrandTotal' => 'double',
        'user_id' => 'integer',
        'purchase_id' => 'integer',
        'people_id' => 'integer',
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
    public function moneyAccount()
    {
        return $this->belongsTo('App\Models\MoneyAccount');
    }

    public function details()
    {
        return $this->hasMany('App\Models\PurchaseReturnDetails');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }


    public function people()
    {
        return $this->belongsTo('App\Models\People');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }

    public function purchase()
    {
        return $this->belongsTo('App\Models\Purchase');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }

    public function scopeFilter($query, $request, $columns = null, $param = null)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('statut', 'LIKE', "%{$search}%")
                ->orWhere('GrandTotal', 'LIKE', "%{$search}%")
                ->orWhere('payment_statut', $search)
                ->orWhereHas('people', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })->orWhere(function ($query) use ($request) {
                    return $query->whereHas('purchase', function ($q) use ($request) {
                        $q->where('Ref', 'LIKE', "%{$request->search}%");
                    });
                })
                ->orWhereHas('warehouse', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
        });
        if ($columns) {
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
