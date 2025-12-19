<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date',
        'Ref',
        'people_id',
        'GrandTotal',
        'warehouse_id',
        'user_id',
        'statut',
        'notes',
        'discount',
        'discount_symbol',
        'currency_id',
        'bill_profit',
        'shipping',
        'TaxNet',
        'tax_rate',
        'created_at',
        'updated_at',
        'deleted_at',
        'status',
        'hijri_date'
    ];

    protected $casts = [
        'GrandTotal' => 'double',
        'user_id' => 'integer',
        'client_id' => 'integer',
        'people_id' => 'integer',
        'warehouse_id' => 'integer',
        'currency_id' => 'integer',
        'discount' => 'double',
        'shipping' => 'double',
        'TaxNet' => 'double',
        'tax_rate' => 'double',

    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function details()
    {
        return $this->hasMany('App\Models\QuotationDetail');
    }

    public function client()
    {
        return $this->belongsTo('App\Models\Client');
    }
    public function people()
    {
        return $this->belongsTo('App\Models\People');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }
    public function scopeFilter($query, $request, $columns = null, $param = null)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('statut', 'LIKE', "%{$search}%")
                ->orWhere('GrandTotal', 'LIKE', "%{$search}%")

                ->orWhereHas('people', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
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
            $model->Ref = 'QT_' . (self::max('id') + 1111);
        });
    }

}
