<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillableExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billable_expenses', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->integer('user_id');
            $table->unsignedBigInteger('supplier_id');
            $table->integer('expense_category_id');
            $table->unsignedBigInteger('people_id')->nullable();
            $table->integer('currency_id');
            $table->unsignedBigInteger('rate');
            $table->integer('warehouse_id');
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->string('Ref');
            $table->string('custom_bill_number');
            $table->enum('payment_status', ['paid', 'unpaid', 'partial'])->default('unpaid');
            $table->string('status');
            $table->unsignedBigInteger('grand_total');
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('RESTRICT')->onDelete('RESTRICT');
            $table->foreign('currency_id')->references('id')->on('currencies')->onUpdate('RESTRICT')->onDelete('RESTRICT');
            $table->foreign('expense_category_id')->references('id')->on('expense_categories')->onUpdate('RESTRICT')->onDelete('RESTRICT');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onUpdate('RESTRICT')->onDelete('RESTRICT');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('billable_expenses');
    }
}
