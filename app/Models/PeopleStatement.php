<?php

namespace App\Models;

use App\Enum\TransactionType;
use App\Jobs\SendWhatsappMessage;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\MoneyAccountStatement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeopleStatement extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    protected $table = 'people_statements';

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peopleAccount()
    {
        return $this->belongsTo(PeopleAccount::class);
    }

    public function moneyAccount()
    {
        return $this->belongsTo(MoneyAccount::class);
    }

    public function people()
    {
        return $this->belongsTo(People::class);
    }

    public function moneyAccountStatement()
    {
        return $this->hasMany(MoneyAccountStatement::class, 'parent_id', 'id');
    }

    public function scopeFilter($query, $request){

        // dd($request->all());

        $query->whereNull('deleted_at');

        if ($request->has('search') && $request->search !== '' && $request->search !== null) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('ref', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('people_id') && $request->people_id !== '' && $request->people_id !== null) {
            $query->where('people_id', $request->people_id);
        }

        if ($request->has('people_account_id') && $request->people_account_id !== '' && $request->people_account_id !== null) {
            $query->where('people_account_id', $request->people_account_id);
        }

        if ($request->has('type') && $request->type !== '' && $request->type !== null) {
            $query->where('type', $request->type);
        }

        return $query;

    }

   

    protected static function booted()
    {
        static::created(function ($peopleStatement) {

            // Check if balance of people and balance of statement is not equal then call the updateBalance

            $peopleAccount = PeopleAccount::find($peopleStatement->people_account_id);
            if ($peopleAccount && (float)$peopleAccount->amount !== (float)$peopleStatement->balance) {
                self::updateBalance($peopleStatement);
            }

            Log::info("people statement created");
            WhatsappService::sendWhatsappMessage($peopleStatement, null);
        });

        static::creating(function ($peopleStatement) {
            $peopleStatement->transaction_type = TransactionType::getTransactionType($peopleStatement->type); 

            // Get the balance of the people account before creating the statement
            $peopleAccount = PeopleAccount::find($peopleStatement->people_account_id);

            if ($peopleStatement->debit_or_credit === 'PayMoney') {
                $peopleStatement->balance = $peopleAccount->amount + $peopleStatement->amount;
            } elseif ($peopleStatement->debit_or_credit === 'ReceiveMoney') {
                $peopleStatement->balance = $peopleAccount->amount - $peopleStatement->amount;
            }
            
        });

        static::updated(function ($peopleStatement) {
            if ($peopleStatement->wasRecentlyCreated) return;
            self::updateBalance($peopleStatement);

        });

        static::deleted(function ($peopleStatement) {
            self::updateBalance($peopleStatement);
        });
        
    }


    private static function updateBalance($peopleStatement)
    {
        $account = $peopleStatement->peopleAccount;
        if (!$account) return;

        $runningBalance = (float) $account->amount;

        $statements = DB::table('people_statements')->whereNull('deleted_at')
            ->where('people_account_id', $peopleStatement->people_account_id)
            ->orderByDesc('id')
            ->select('id', 'amount', 'debit_or_credit')
            ->limit(3000)->get();
        

        foreach ($statements as $statement) {
            // Update current statement with the known running balance
            DB::table('people_statements')
                ->where('id', $statement->id)
                ->update(['balance' => $runningBalance]);

            // Reverse the transaction to get previous balance
            $amount = (float)$statement->amount;

            if ($statement->debit_or_credit === 'PayMoney') {
                $runningBalance -= $amount;
            } elseif ($statement->debit_or_credit === 'ReceiveMoney') {
                $runningBalance += $amount;
            }
        }
    }

}