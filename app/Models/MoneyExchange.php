<?php

namespace App\Models;

use App\Models\MoneyAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MoneyExchange extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_account_id',
        'to_account_id',
        'from_account_amount',
        'to_account_amount',
        'exchange_type',
        'notes',
        'date',
        'hijri_date',
        'people_id'
    ];
    public function fromAccount()
    {
        return $this->belongsTo(MoneyAccount::class, 'from_account_id')->withTrashed();
    }

    public function toAccount()
    {
        return $this->belongsTo(MoneyAccount::class, 'to_account_id')->withTrashed();
    }

    
    public function people()
    {
        return $this->belongsTo(People::class);
    }
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        } else {
            $query->whereHas('fromAccount', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })->orWhereHas('toAccount', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');

            });

        }
    }


}
