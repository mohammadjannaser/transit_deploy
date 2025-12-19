<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnExchangeTypeToMoneyExchangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('money_exchanges', function (Blueprint $table) {
            $table->string('exchange_type')->default('MoneyAccount')->nullable();
            $table->unsignedBigInteger('people_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('money_exchanges', function (Blueprint $table) {
            $table->dropColumn('exchange_type');
            $table->dropColumn('people_id');
        });
    }
}
