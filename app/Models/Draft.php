<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Draft extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'data', 'date', 'currency', 'customer_id', 'currency_id','grand_total'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    public function people()
    {
        return $this->belongsTo(People::class,'customer_id');
    }
}
