<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReturnsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('purchase_returns', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->integer('user_id')->index('user_id_returns');
			$table->date('date');
			$table->date('hijri_date')->nullable();
			$table->string('Ref', 192);
			$table->unsignedBigInteger('people_id')->nullable();
			$table->unsignedBigInteger('money_account_id')->nullable();
			$table->integer('warehouse_id')->index('purchase_return_warehouse_id');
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
			$table->integer('purchase_id')->nullable()->index('purchase_id_purchase_returns');
            $table->foreign('purchase_id', 'purchase_id_purchase_returns')->references('id')->on('purchases')->onUpdate('RESTRICT')->onDelete('RESTRICT');
    		$table->foreign('currency_id')->references('id')->on('currencies');
			$table->foreign('user_id', 'purchase_return_user_id')->references('id')->on('users')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('warehouse_id', 'purchase_return_warehouse_id')->references('id')->on('warehouses')->onUpdate('RESTRICT')->onDelete('RESTRICT');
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
		Schema::drop('purchase_returns');
	}

}
