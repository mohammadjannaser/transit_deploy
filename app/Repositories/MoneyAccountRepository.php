<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Currency;
use App\Models\MoneyAccount;
use Morilog\Jalali\Jalalian;
use App\Models\MoneyExchange;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\MoneyAccountStatement;
use App\Http\Resources\MoneyAccountResource;
use App\Services\UserAccountWarehouseService;

class MoneyAccountRepository implements MoneyAccountRepositoryInterface
{
    public function getAllMoneyAccounts()
    {
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts();
        return $moneyAccounts;
    }

    public function getAuthMoneyAccounts()
    {
        $user_auth = auth()->user();
        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);
        return $moneyAccounts;
    }

    public function getAllCurrencies()
    {
        return Currency::whereNull('deleted_at')->get();
    }

    public function storeMoneyAccount($newMoneyAccount): MoneyAccountResource
    {
        try {

            return new MoneyAccountResource(MoneyAccount::create($newMoneyAccount));
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
    public function updateMoneyAccount($updateMoneyAccout, MoneyAccount $moneyAccount): MoneyAccountResource
    {

        
        try {
          

            $difference = $updateMoneyAccout['amount'] - $moneyAccount['amount'];

            if($difference < 0){
                // pay money
            
                MoneyAccountStatement::create([
                    'currency_id' => $moneyAccount['currency_id'],
                    'money_account_id' => $moneyAccount['id'],
                    'type' => 'account_adjustment',
                    'date' => Carbon::now(),
                    'hijri_date' => Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                    'amount' => abs($difference),
                    'debit_or_credit' => 'PayMoney',
                    'rate' => Currency::find($moneyAccount['currency_id'])->rate,
                    'record_id' => null,
                    'parent_id' => null,
                ]);


            }
            else if($difference > 0){
                // type = receive money
                MoneyAccountStatement::create([
                    'currency_id' => $moneyAccount['currency_id'],
                    'money_account_id' => $moneyAccount['id'],
                    'type' => 'account_adjustment',
                    'date' => Carbon::now(),
                    'hijri_date' => Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                    'amount' => abs($difference),
                    'debit_or_credit' => 'ReceiveMoney',
                    'rate' => Currency::find($moneyAccount['currency_id'])->rate,
                    'record_id' => null,
                    'parent_id' => null,
                ]);

            }

        
            $moneyAccount->update(['name' => $updateMoneyAccout['name']]);
            $moneyAccount->refresh();

            // dd($moneyAccount);

        

            return new MoneyAccountResource($moneyAccount);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function deleteMoneyAccount(MoneyAccount $moneyAccount)
    {
        try {

            return $moneyAccount->delete();
        } catch (\Throwable $th) {

            return response()->json(array('message' => $th->getMessage()), 500);
        }
    }
    public function deleteMoneyAccountBySelection(array $selectedIds)
    {

        try {

            MoneyAccount::whereIn('id', $selectedIds)->delete();
            return response()->json(['message' => 'Selected money accounts deleted successfully'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function storeMoneyExchange(array $validated)
    {


        try {
            DB::beginTransaction();

            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
            $validated['exchange_type'] ='MoneyAccount';
            $exchange = MoneyExchange::create($validated);

            $fromCurrencyId = MoneyAccount::where('id', $validated['from_account_id'])->value('currency_id');
            $fromCurrency = Currency::where('id', $fromCurrencyId)->first();
            MoneyAccountStatement::create([
                'currency_id' => $fromCurrencyId,
                'money_account_id' => $validated['from_account_id'],
                'type' => 'money_transfer',
                'date' => $validated['date'],
                'hijri_date' => Jalalian::fromDateTime($validated['date'])->format('Y/m/d'),
                'amount' => $validated['from_account_amount'],
                'debit_or_credit' => 'PayMoney',
                'rate' => $fromCurrency->rate,
                'description' => $validated['notes'],
                'record_id' => $exchange->id,
                'parent_id' => $exchange->id,
            ]);

            $toCurrencyId = MoneyAccount::where('id', $validated['to_account_id'])->value('currency_id');
            $toCurrency = Currency::where('id', $toCurrencyId)->first();
            MoneyAccountStatement::create([
                'currency_id' => $toCurrencyId,
                'money_account_id' => $validated['to_account_id'],
                'type' => 'money_transfer',
                'date' => $validated['date'],
                'hijri_date' => Jalalian::fromDateTime($validated['date'])->format('Y/m/d'),
                'amount' => $validated['to_account_amount'],
                'debit_or_credit' => 'ReceiveMoney',
                'rate' => $toCurrency->rate,
                'description' => $validated['notes'],
                'record_id' => $exchange->id,
                'parent_id' => $exchange->id,
            ]);
            DB::commit();

            return response()->json([
                'message' => 'money exchange was successfully processed',
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();

            // Log the exception for debugging
            Log::error($th);

            return response()->json([
                'message' => 'Failed to process money exchange',
            ], 500);
            // Handle the exception or rethrow it based on your needs
        }
    }
}
