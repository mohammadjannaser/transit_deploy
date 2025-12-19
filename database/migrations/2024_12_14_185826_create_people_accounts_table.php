<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeopleAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('people_accounts', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->decimal('amount', 20, 2); 
            $table->decimal('initial_amount', 10, 2); 
            $table->integer('currency_id');
            $table->integer('people_id');
            $table->string('debit_or_credit')->nullable();
            $table->foreign('currency_id')->references('id')->on('currencies');
            // $table->foreign('people_id')->references('id')->on('people');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('people_accounts');
    }
}
