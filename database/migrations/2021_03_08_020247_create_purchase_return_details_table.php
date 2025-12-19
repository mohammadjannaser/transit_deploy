<?php

use App\Models\Currency;
use App\Models\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReturnDetailsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('purchase_return_details', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->foreignIdFor(Warehouse::class);
			$table->integer('id', true);
			$table->decimal('cost', 16, 3);
			$table->float('TaxNet', 10, 0)->nullable()->default(0);
			$table->string('tax_method', 192)->nullable()->default('1');
			$table->float('discount', 10, 0)->nullable()->default(0);
			$table->string('discount_method', 192)->nullable()->default('1');
			$table->float('total', 10, 0);
			$table->float('quantity', 10, 0);
			$table->integer('purchase_return_id')->index('purchase_return_id_return');
			$table->integer('product_id')->index('product_id_details_purchase_return');
			$table->integer('product_variant_id')->nullable()->index('purchase_return_product_variant_id');
			$table->integer('purchase_unit_id')->nullable();
			$table->string('unit_name')->nullable();
			$table->string('unit_operator_value')->nullable();
			$table->string('unit_operator')->nullable();

	
			$table->unsignedBigInteger('currency_id')->nullable();
			$table->unsignedBigInteger('purchase_detail_id')->nullable();
            $table->foreign('purchase_unit_id', 'unit_id_purchase_return_details')->references('id')->on('units')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('product_id', 'product_id_details_purchase_return')->references('id')->on('products')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('purchase_return_id', 'purchase_return_id_return')->references('id')->on('purchase_returns')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('product_variant_id', 'purchase_return_product_variant_id')->references('id')->on('product_variants')->onUpdate('RESTRICT')->onDelete('RESTRICT');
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
		Schema::drop('purchase_return_details');
	}

}
