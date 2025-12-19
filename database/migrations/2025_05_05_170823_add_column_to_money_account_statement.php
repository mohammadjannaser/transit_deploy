<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToMoneyAccountStatement extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('money_account_statements', function (Blueprint $table) {
            // user_id
            $table->unsignedBigInteger('user_id')->nullable()->after('record_id');
            // people_id    
            $table->unsignedBigInteger('people_id')->nullable()->after('user_id');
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
   
            $table->dropColumn('user_id');
            $table->dropColumn('people_id');
        });
    }
}
