<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippmentCost extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'purchase_id',
        'money_account_id',
        'warehouse_id',
        'date',
        'hijri_date',
        'amount',
        'description',
        'rate'
    ];
    // protected $dates = ['deleted_at'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
    public function moneyAccount()
    {
        return $this->belongsTo(MoneyAccount::class);
    }

     // Access currency through moneyAccount
     public function currency()
     {
         return $this->hasOneThrough(
             Currency::class,
             MoneyAccount::class,
             'currency_id', // Foreign key on MoneyAccount table (intermediate model)
             'id', // Foreign key on Currency table (target model)
             'money_account_id', // Local key on ShippmentCost table (source model)
             'id' // Local key on MoneyAccount table (intermediate model)
         );
     }
}
