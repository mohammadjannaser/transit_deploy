<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToCustomBillSetting extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('custom_bill_settings', function (Blueprint $table) {
            $table->boolean('show_miladi_date')->default(0);
            $table->boolean('show_hijri_date')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('custom_bill_settings', function (Blueprint $table) {
            $table->dropColumn('show_miladi_date');
            $table->dropColumn('show_hijri_date');
        });
    }
}
