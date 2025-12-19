<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Morilog\Jalali\Jalalian;

class MoneyAccount extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'amount', 'currency_id','initial_amount'];

    protected $casts = [
        'amount' => 'double',
        'currency_id' => 'integer',
    ];
    public function fromExchanges()
    {
        return $this->morphMany(MoneyExchange::class, 'fromAccount', 'exchange_type', 'from_account_id');
    }

    public function toExchanges()
    {
        return $this->morphMany(MoneyExchange::class, 'toAccount', 'exchange_type', 'to_account_id');
    }
    public function currency()
    {
        return $this->belongsTo('App\Models\Currency');
    }

    public function assignedUsers()
    {
        return $this->belongsToMany('App\Models\User');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($account) {
            MoneyAccountStatement::create([
                'currency_id' => $account->currency_id,
                'money_account_id' => $account->id,
                'amount' => $account->initial_amount,
                'debit_or_credit' => 'ReceiveMoney',
                'type' => 'OpeningBalance',
                'date' => Carbon::now(),
                'hijri_date' => Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                'rate' => $account->currency->rate
            ]);
        });
    }
}
