<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class PeopleAccount extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    public function people()
    {
        return $this->belongsTo(People::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function fromExchanges()
    {
        return $this->morphMany(MoneyExchange::class, 'fromAccount', 'exchange_type', 'from_account_id');
    }

    public function toExchanges()
    {
        return $this->morphMany(MoneyExchange::class, 'toAccount', 'exchange_type', 'to_account_id');
    }

    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }
        $query->whereHas('people', function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        });
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($account) {
            PeopleStatement::create([
                'currency_id' => $account->currency_id,
                'user_id' => Auth::id(),
                'people_id' => $account->people_id,
                'people_account_id' => $account->id,
                'amount' => $account->initial_amount,
                'debit_or_credit' => $account->debit_or_credit??'PayMoney',
                'type' => 'OpeningBalance',
                'date' => Carbon::now(),
                'hijri_date' => Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                'rate' => $account->currency->rate
            ]);
        });
    }
}