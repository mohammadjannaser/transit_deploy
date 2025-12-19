<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rent extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['user_id', 'currency_id','hijri_date','to_hijri_date', 'people_id', 'deleted_at', 'rate', 'charges', 'client_id', 'money_account_id', 'paid_amount', 'warehouse_id', 'date', 'to_date', 'Ref', 'grand_total', 'pre_paid', 'status', 'description', 'custom_bill_number'];
    protected $dates = ['deleted_at'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function people()
    {
        return $this->belongsTo(People::class);
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
    public function moneyAccount()
    {
        return $this->belongsTo(MoneyAccount::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function details()
    {
        return $this->hasMany('App\Models\RentDetail');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->Ref = 'RE_' . (self::max('id') + 1111);
        });
    }

}
