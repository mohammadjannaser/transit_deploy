<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Purchase extends model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'Ref',
        'warehouse_id',
        'GrandTotal',
        'discount',
        'discount_symbol',
        'shipping',
        'statut',
        'notes',
        'TaxNet',
        'tax_rate',
        'paid_amount',
        'payment_statut',
        'custom_bill_number',
        'created_at',
        'updated_at',
        'deleted_at',
        'currency_id',
        'money_account_id', 
        'rate',
        'people_id',
        'hijri_date',
        'user_id'
    ];

    protected $casts = [
        'user_id' => 'integer',
        'provider_id' => 'integer',
        'people_id' => 'integer',
        'warehouse_id' => 'integer',
        'GrandTotal' => 'double',
        'discount' => 'double',
        'shipping' => 'double',
        'TaxNet' => 'double',
        'tax_rate' => 'double',
        'paid_amount' => 'double',
    ];

    public function details()
    {
        return $this->hasMany('App\Models\PurchaseDetail');
    }
    public function moneyAccount()
    {
        return $this->belongsTo('App\Models\MoneyAccount');
    }

    public function provider()
    {
        return $this->belongsTo('App\Models\Provider');
    }
    public function people()
    {
        return $this->belongsTo('App\Models\People');
    }


    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }
    public function shipmentCosts()
    {
        return $this->hasMany(ShippmentCost::class, 'purchase_id');
    }
    public function user()
    {
        return $this->belongsTo('App\Models\User');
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
                ->orWhere('custom_bill_number', 'LIKE', "%{$search}%")
                ->orWhere('statut', 'LIKE', "%{$search}%")
                ->orWhere('GrandTotal', $search)
                ->orWhere('payment_statut', 'LIKE', "{$search}")
                ->orWhereHas('people', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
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
            $model->Ref = 'PR_' . (self::max('id') + 1111);
        });
    }
}
