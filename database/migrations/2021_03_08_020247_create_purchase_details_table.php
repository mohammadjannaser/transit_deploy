<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseDetailsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('purchase_details', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->float('cost', 10, 0);
			$table->float('TaxNet', 10, 0)->nullable()->default(0);
			$table->string('tax_method', 192)->nullable()->default('1');
			$table->float('discount', 10, 0)->nullable()->default(0);
			$table->string('discount_method', 192)->nullable()->default('1');
			$table->integer('purchase_id')->index('purchase_id');
			$table->integer('product_id')->index('product_id');
			$table->integer('product_variant_id')->nullable()->index('purchase_product_variant_id');
			$table->float('total', 10, 0);
			$table->float('total_cost', 10, 0);
			$table->float('quantity', 10, 0);
			$table->integer('purchase_unit_id')->nullable();
			$table->boolean('is_it_expired')->default(false);
			$table->text('imei_number')->nullable();
            $table->boolean('is_expiry_date_set')->default(false);
			$table->unsignedBigInteger('currency_id')->nullable();
			$table->unsignedDecimal('rate')->nullable();
			$table->integer('warehouse_id')->nullable();
			$table->date('expiry_date')->nullable();
			$table->string('batch_no')->nullable();
			$table->string('unit_name')->nullable();
			$table->string('unit_operator_value')->nullable();
			$table->string('unit_operator')->nullable();

			$table->unsignedDecimal('net_cost_in_base_currency');
            $table->foreign('purchase_unit_id', 'purchase_unit_id_purchase')->references('id')->on('units')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('product_id', 'product_id')->references('id')->on('products')->onUpdate('CASCADE')->onDelete('RESTRICT');
			$table->foreign('purchase_id', 'purchase_id')->references('id')->on('purchases')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('product_variant_id', 'purchase_product_variant_id')->references('id')->on('product_variants')->onUpdate('NO ACTION')->onDelete('NO ACTION');
			$table->timestamps(6);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('purchase_details');
	}

}
