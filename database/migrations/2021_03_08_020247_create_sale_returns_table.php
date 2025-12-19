<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaleReturnsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sale_returns', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->integer('user_id')->index('user_id_returns');
			$table->date('date');
			$table->date('hijri_date')->nullable();
			$table->unsignedBigInteger('people_id')->nullable();
			$table->unsignedBigInteger('money_account_id')->nullable();
			$table->string('Ref', 192);
			$table->integer('client_id')->index('client_id_returns');
			$table->integer('warehouse_id')->index('warehouse_id_sale_return_id');
			$table->float('tax_rate', 10, 0)->nullable()->default(0);
			$table->float('TaxNet', 10, 0)->nullable()->default(0);
			$table->float('discount', 10, 0)->nullable()->default(0);
			$table->string('discount_symbol')->nullable()->default('%');
			$table->float('shipping', 10, 0)->nullable()->default(0);
			$table->float('GrandTotal', 10, 0);
			$table->float('paid_amount', 10, 0)->default(0);
			$table->string('payment_statut', 192);
			$table->string('statut', 192);
			$table->text('notes')->nullable();
			$table->integer('currency_id');
			$table->unsignedDecimal('rate')->nullable();//
			$table->integer('sale_id')->nullable()->index('sale_id_return_sales');
            $table->foreign('sale_id', 'sale_id_return_sales')->references('id')->on('sales')->onUpdate('RESTRICT')->onDelete('RESTRICT');
    		$table->foreign('currency_id')->references('id')->on('currencies');
			$table->foreign('user_id', 'user_id_returns')->references('id')->on('users')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('warehouse_id', 'warehouse_id_sale_return_id')->references('id')->on('warehouses')->onUpdate('RESTRICT')->onDelete('RESTRICT');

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
		Schema::drop('sale_returns');
	}

}
