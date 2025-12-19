<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id','date','hijri_date','Ref', 'sale_id', 'delivered_to', 'shipping_address', 'status', 'shipping_details',

    ];

    protected $casts = [
        'user_id' => 'integer',
        'sale_id' => 'integer',
    ];


    public function sale()
    {
        return $this->belongsTo('App\Models\Sale');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    public function scopeSearch($query, $search)
    {
        $query->when($search, function ($query) use ($search) {
            $query->where('Ref', 'LIKE', "%{$search}%")
                ->orWhere('status', 'LIKE', "%{$search}%")
                ->orWhere('delivered_to', 'LIKE', "%{$search}%")
                ->orWhereHas('sale.people', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('sale', function ($q) use ($search) {
                    $q->where('Ref', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('sale.warehouse', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
        });

        return $query;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->Ref = 'SM_' . (self::max('id') + 1111);
        });
    }
}
