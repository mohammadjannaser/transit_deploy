<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'Ref',
        'is_pos',
        'GrandTotal',
        'qte_retturn',
        'TaxNet',
        'tax_rate',
        'notes',
        'total_retturn',
        'warehouse_id',
        'user_id',
        'statut',
        'discount',
        'discount_method',
        'discount_symbol',
        'shipping',
        'paid_amount',
        'payment_statut',
        'custom_bill_number',
        'created_at',
        'updated_at',
        'deleted_at',
        'shipping_status',
        'rate',
        'currency_id',
        'date_time',
        'people_id',
        'money_account_id',
        'hijri_date'

    ];

    protected $casts = [
        'is_pos' => 'integer',
        'GrandTotal' => 'double',
        'qte_retturn' => 'double',
        'total_retturn' => 'double',
        'user_id' => 'integer',
        'client_id' => 'integer',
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
    public function details()
    {
        return $this->hasMany('App\Models\SaleDetail');
    }
    public function people()
    {
        return $this->belongsTo('App\Models\People');
    }
    public function moneyAccount()
    {
        return $this->belongsTo('App\Models\MoneyAccount');
    }
  
       public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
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
                ->orWhere('shipping_status', 'LIKE', "{$search}")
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
            $model->Ref = 'SL_' . (self::max('id') + 1111);
            $model->date_time = Carbon::now();
        });
    }
}
