<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $table = 'transfers';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'id', 'date','user_id', 'from_warehouse_id', 'to_warehouse_id',
        'items', 'statut', 'notes', 'GrandTotal', 'discount','currency_id' , 'shipping', 'TaxNet', 'tax_rate',
        'created_at', 'updated_at', 'deleted_at','hijri_date'
    ];

    protected $casts = [
        'user_id' => 'integer',
        'from_warehouse_id' => 'integer',
        'to_warehouse_id' => 'integer',
        'items' => 'double',
        'GrandTotal' => 'double',
        'discount' => 'double',
        'shipping' => 'double',
        'TaxNet' => 'double',
        'tax_rate' => 'double',

    ];
    public function details()
    {
        return $this->hasMany(TransferDetail::class, 'transfer_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }


    public function from_warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse', 'from_warehouse_id');
    }

    public function to_warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse', 'to_warehouse_id');
    }
    public function scopeFilter($query, $request, $columns, $param)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('statut', 'LIKE', "%{$search}%")
               
                ->orWhereHas('from_warehouse', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('to_warehouse', function ($q) use ($search) {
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
            $model->Ref = 'TR_' . (self::max('id') + 1111);
        });
    }
}
