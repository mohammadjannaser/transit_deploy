<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'date', 'Ref', 'user_id', 'warehouse_id','hijri_date',
        'items', 'notes', 'created_at', 'updated_at', 'deleted_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'warehouse_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function details()
    {
        return $this->hasMany('App\Models\AdjustmentDetail');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Models\Warehouse');
    }
    public function scopeFilter($query, $request, $columns, $param)
    {
        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where('Ref', 'LIKE', "%{$search}%")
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
            $model->Ref = 'AD_' . (self::max('id') + 1111);
        });
    }

}
