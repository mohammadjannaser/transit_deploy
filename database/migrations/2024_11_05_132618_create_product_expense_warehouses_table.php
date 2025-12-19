<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExpenseWarehousesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_expense_warehouses', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->unsignedBigInteger('expense_product_id');
            $table->integer('warehouse_id');
            $table->float('quantity', 10, 0);
            $table->timestamps();
            $table->foreign('expense_product_id')->references('id')->on('expense_products')->onDelete('RESTRICT')->onUpdate('RESTRICT');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('RESTRICT')->onUpdate('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_expense_warehouses');
    }
}
