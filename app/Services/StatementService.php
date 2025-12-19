<?php

namespace App\Services;
use App\Models\Currency;
use App\Models\MoneyAccount;
use App\Models\MoneyAccountStatement;
use App\Models\People;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use Carbon\Carbon;


class StatementService
{



    public static function reverseTransactions($recordId, $types, $moneyAccountType)
    {

        // Reverse the MoneyAccountStatement associated with the record
        $peopleStatements = PeopleStatement::whereIn('type', $types)->where('record_id', $recordId)->get();

        if ($peopleStatements) {
            foreach ($peopleStatements as $peopleStatement) {
                // Remove the moneyAccount statement associated with the PeopleStatement
                if ($peopleStatement->transaction_type == 'payment') {
                    MoneyAccountStatement::whereIn('type', [$peopleStatement->type, 'return_amount'])
                        ->where('parent_id', $peopleStatement->id)->delete();
                }

                // Delete the PeopleStatement
                $peopleStatement->delete();
            }
        }

    }
    public static function getPeopleAccount($people_id, $currency_id)
    {
        $people = People::where('id', $people_id)->value('name');
        $currency = Currency::where('id', $currency_id)->value('code');
        return PeopleAccount::firstOrCreate(
            [
                'people_id' => $people_id,
                'currency_id' => $currency_id
            ],
            [
                'name' => $people . '_' . $currency,
                'amount' => 0,
                'initial_amount' => 0,
                'date' => Carbon::now(),
                'debit_or_credit' => 'PayMoney',
            ]
        );
    }

}