<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillableExpenseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billable_expense_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('expense_product_id');
            $table->unsignedBigInteger('billable_expense_id');
            $table->unsignedBigInteger('quantity');
            $table->unsignedBigInteger('cost');
            $table->string('unit');
            $table->unsignedBigInteger('sub_total');
            $table->timestamps();
            $table->foreign('expense_product_id')->references('id')->on('expense_products')->onUpdate('RESTRICT')->onDelete('RESTRICT');
            $table->foreign('billable_expense_id')->references('id')->on('billable_expenses')->onUpdate('RESTRICT')->onDelete('RESTRICT');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('billable_expense_details');
    }
}
