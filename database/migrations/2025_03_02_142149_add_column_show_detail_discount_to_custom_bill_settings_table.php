<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnShowDetailDiscountToCustomBillSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('custom_bill_settings', function (Blueprint $table) {
            $table->boolean('show_detail_discount')->default(1);
            $table->boolean('show_customer_phone')->default(1);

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
            $table->dropColumn('show_detail_discount');
            $table->dropColumn('show_customer_phone');

        });
    }
}
