<?php

namespace App\Models;

use App\Models\Unit;
use App\Models\User;
use App\Models\People;
use App\Models\BaseModel;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Cargo extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'cargo';

    protected $fillable = [
        'send_date',
        'supplier_id',
        'cargo_id', // if you rename in migration, update here too
        'builti_number',
        'quantity',
        'unit_id',
        'status',
        'received_date',
        'description',
        'user_id',
    ];

    /**
     * Relationships
     */
    public function supplier()
    {
        return $this->belongsTo(People::class, 'supplier_id');
    }

    public function cargo() // or cargoRelation() if you keep cargo_id
    {
        return $this->belongsTo(People::class, 'cargo_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearch($query, $request)
    {
        
        if ($request->has('search') && $request->search !== '' && $request->search !== null) {
            $search = $request->search;
            $query->where('builti_number', 'LIKE', "%{$search}%");
        }
        
        
        return $query;
    }

    public function scopeFilter($query, $request)
    {
      

        if ($request->has('search') && $request->search !== '' && $request->search !== null) {
            $query->search($request);
        }

        if ($request->has('send_date') && $request->send_date !== '' && $request->send_date !== null) {
            $query->where('send_date', $request->send_date);
        }

        if ($request->has('received_date') && $request->received_date !== '' && $request->received_date !== null) {
            $query->where('received_date', $request->received_date);
        }

        if ($request->has('supplier_id') && $request->supplier_id !== '' && $request->supplier_id !== null) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->has('cargo_id') && $request->cargo_id !== '' && $request->cargo_id !== null) {
            $query->where('cargo_id', $request->cargo_id);
        }

        if ($request->has('status') && $request->status !== '' && $request->status !== null) {
            $query->where('status', $request->status);
        }

        return $query;
        
    }

    protected static function booted()
    {
  
        static::creating(function ($model) {
            $model->user_id = auth()->id();

            if($model->status == 'pending'){
                $model->received_date = null;
            }
           

        });


        static::updating(function ($model) {

            if($model->status == 'pending'){
                $model->received_date = null;
            }

        });

        static::updated(function ($model) {
         
        });

        static::deleted(function ($model) {
         
        });
        
    }
}