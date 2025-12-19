<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceProduct extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['user_id','currency_id','name','price'];
    protected $dates = ['deleted_at'];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function currency(){
        return $this->belongsTo(Currency::class);
    }

    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }
        return $query->where('name', 'like', '%' . $search . '%');
    }
}
