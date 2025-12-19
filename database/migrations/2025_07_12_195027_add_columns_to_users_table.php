<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
       
			$table->integer('default_currency')->nullable()->default(1);
			$table->string('default_language', 192)->default('en');
            $table->integer('default_customer')->nullable()->default(1);
            $table->integer('default_warehouse')->nullable()->default(1);
            $table->string('timezone')->default('Asia/Kabul');
            $table->enum('date_type', ['hijri_shamsi', 'gregorian'])->default('hijri_shamsi');
            // For Whatsapp Integration
            $table->string('whatsapp_session_name',100)->nullable();
            $table->string('whatsapp_api_key',100)->nullable();
	
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('default_currency');
            $table->dropColumn('default_language');
            $table->dropColumn('default_customer');
            $table->dropColumn('default_warehouse');
            $table->dropColumn('timezone');
            $table->dropColumn('date_type');
            // For Whatsapp Integration
            $table->dropColumn('whatsapp_session_name');
            $table->dropColumn('whatsapp_api_key');
        });
    }
}
