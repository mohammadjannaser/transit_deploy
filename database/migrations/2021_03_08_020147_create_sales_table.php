<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->integer('user_id')->index('user_id_sales');
			$table->date('date');
			$table->date('hijri_date')->nullable();
			$table->unsignedBigInteger('people_id');
			$table->string('Ref', 192);
			$table->boolean('is_pos')->nullable()->default(0);
			$table->integer('warehouse_id')->index('warehouse_id_sale');
			$table->float('tax_rate', 10, 0)->nullable()->default(0);
			$table->float('TaxNet', 10, 0)->nullable()->default(0);
			$table->float('discount', 10, 0)->nullable()->default(0);
			$table->string('discount_symbol')->nullable()->default('%');
			$table->float('shipping', 10, 0)->nullable()->default(0);
			$table->float('GrandTotal', 10, 0)->default(0);
			$table->float('paid_amount', 10, 0)->default(0);
			$table->string('payment_statut', 192);
			$table->string('statut');
			$table->string('shipping_status')->nullable();
			$table->text('notes')->nullable();
			$table->integer('currency_id');
			$table->string('custom_bill_number')->nullable();
			$table->unsignedDecimal('rate')->nullable();//
			$table->string('billProfit')->nullable();
			$table->dateTime('date_time')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->foreign('user_id', 'user_id_sales')->references('id')->on('users')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('warehouse_id', 'warehouse_id_sale')->references('id')->on('warehouses')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->timestamps(6);
			$table->softDeletes();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales');
	}

}
