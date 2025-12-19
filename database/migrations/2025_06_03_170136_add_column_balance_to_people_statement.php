<?php

use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnBalanceToPeopleStatement extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table((new PeopleStatement())->getTable(), function (Blueprint $table) {
            if (!Schema::hasColumn((new PeopleStatement())->getTable(), 'balance')) {
                $table->decimal('balance', 15, 2)->default(0)->after('amount');
            }
        });

        // Optionally, you can set the balance for existing records if needed

        // First Get all People Accounts then loop through each PeopleStatement
        $peopleAccounts = PeopleAccount::all();
        foreach ($peopleAccounts as $peopleAccount) {
            $peopleStatements = PeopleStatement::where('people_account_id', $peopleAccount->id)->get();


            $runningBalances = [];

            foreach ($peopleStatements as $peopleStatement) {
                $currencyId = (string) $peopleStatement['currency_id'];
                $amountValue = (float) filter_var($peopleStatement['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

                if (!isset($runningBalances[$currencyId])) {
                    $runningBalances[$currencyId] = 0;
                }
                if ($peopleStatement['debit_or_credit'] === 'PayMoney') {
                    $runningBalances[$currencyId] += $amountValue;
                } elseif ($peopleStatement['debit_or_credit'] === 'ReceiveMoney') {
                    $runningBalances[$currencyId] -= $amountValue;
                }

               
                $peopleStatement->updateQuietly(['balance' => $runningBalances[$currencyId]]);
            
            }
        }
    
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('people_statement', function (Blueprint $table) {
            if (Schema::hasColumn((new PeopleStatement())->getTable(), 'balance')) {
                $table->dropColumn('balance');
            }
        });
    }
}
