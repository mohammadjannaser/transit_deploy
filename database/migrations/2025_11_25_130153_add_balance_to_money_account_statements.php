<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBalanceToMoneyAccountStatements extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('money_account_statements', function (Blueprint $table) {
            $table->decimal('balance', 20, 2)->after('amount')->default(0);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('money_account_statements', function (Blueprint $table) {
            $table->dropColumn('balance');
        });
    }
}
