<?php

namespace App\Models;

use App\Models\Group;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class People extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    public const GROUP_ID = 'group_id';


    public function currency(){
        return $this->belongsTo(Currency::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function peopleAccounts()
    {
        return $this->hasMany(PeopleAccount::class, 'people_id', 'id');
    }
    

    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }
        $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('phone', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhere('kata_number', 'like', '%' . $search . '%');


        return $query;

        
    }

    public function scopeFilter($query, $request)
    {
        $query->when($request->input('search'), function ($query, $search) {
            $query->search($search);
        });

        $query->when($request->input('accountType'), function ($query, $accountType) {
            $query->whereHas('peopleAccounts', function ($query) use ($accountType) {
                if ($accountType === 'receivable') {
                    $query->where('amount', '>', 0);
                } elseif ($accountType === 'payable') {
                    $query->where('amount', '<', 0);
                }
            });
        });

        if (!auth()->user()->hasPermission('view_supplier')) {
            $query->where('type', '!=', 'supplier');
        }
   
        return $query;
    }

    public function balance()
    {
        return $this->peopleAccounts->map(function ($account) {
            if ($account->currency && $account->amount != 0) {
                return $account->currency->code . ' ' . round($account->amount, 2);
            }
            return null; // Handle cases where currency is null
        })->filter()->implode('|');
    }

    public function totalPaymentSent()
    {
        $totalDepositsByCurrency = PeopleStatement::with('currency')
            ->where('people_id', $this->id)
            ->where('debit_or_credit', 'PayMoney')
            ->get()
            ->groupBy('currency_id')
            ->map(function ($statements, $currencyId) {
                $totalAmount = $statements->sum('amount');
                $currencyCode = optional($statements->first()->currency)->code;
                return number_format($totalAmount, 2) . ($currencyCode ? ' ' . $currencyCode : '');
            });
        return $totalDepositsByCurrency->implode('|');
    }

    public function totalPaymentReceived()
    {
        $totalWithdrawsByCurrency = PeopleStatement::with('currency')
            ->where('people_id', $this->id)
            ->where('debit_or_credit', 'ReceiveMoney')
            ->get()
            ->groupBy('currency_id')
            ->map(function ($statements, $currencyId) {
                $totalAmount = $statements->sum('amount');
                $currencyCode = optional($statements->first()->currency)->code;
                return number_format($totalAmount, 2) . ($currencyCode ? ' ' . $currencyCode : '');
            });
        return $totalWithdrawsByCurrency->implode('|');
    }
    
}
