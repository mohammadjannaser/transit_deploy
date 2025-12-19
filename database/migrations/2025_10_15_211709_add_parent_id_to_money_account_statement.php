<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentIdToMoneyAccountStatement extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('money_account_statements', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->after('record_id');
        });

        // Assign the current record_id to parent_id for existing records
        DB::table('money_account_statements')->update(['parent_id' => DB::raw('record_id')]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('money_account_statements', function (Blueprint $table) {
            $table->dropColumn('parent_id');
        });
    }
}
