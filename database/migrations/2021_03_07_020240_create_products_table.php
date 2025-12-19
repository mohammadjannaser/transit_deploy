<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('products', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->string('type_product');
			$table->string('code', 192);
			$table->string('Type_barcode', 192);
			$table->string('name', 192);
			$table->float('cost', 10, 0);
			$table->float('price', 10, 0);
			$table->integer('category_id')->index('category_id');
			$table->integer('brand_id')->nullable()->index('brand_id_products');
			$table->integer('unit_id')->nullable()->index('unit_id_products');
			$table->integer('currency_id');
			$table->unsignedBigInteger('price_currency_id')->nullable();
			$table->integer('unit_sale_id')->nullable()->index('unit_id_sales');
			$table->integer('unit_purchase_id')->nullable()->index('unit_purchase_products');
			$table->float('TaxNet', 10, 0)->nullable()->default(0);
			$table->string('tax_method', 192)->nullable()->default('1');
			$table->text('image')->nullable();
			$table->text('note')->nullable();
			$table->float('stock_alert', 10, 0)->nullable()->default(0);
			$table->boolean('is_variant')->default(0);
			$table->boolean('is_active')->nullable()->default(1);

			$table->boolean('not_selling')->default(0);
			$table->boolean('is_expire_date')->default(false);
            $table->date('expiry_date')->nullable();
            $table->enum('expiry_date_type',['fa', 'en'])->nullable();
			$table->unsignedDecimal('net_cost_in_base_currency')->default(0);
            $table->unsignedDecimal('net_price_in_base_currency')->default(0);
			$table->decimal('averageCost')->default(0);
			$table->boolean('is_batch_no_set')->default(false);
            $table->string('batch_no')->nullable();
			$table->boolean('is_manufacture_date')->default(false);
            $table->date('manufacture_date')->nullable();
            $table->text('location')->nullable();
            $table->string('generic_name')->nullable();
			$table->float('expire_alert', 10, 0)->nullable()->default(0);
    		$table->foreign('currency_id')->references('id')->on('currencies');
			$table->boolean('is_unique_product_identifier_set')->default(0);
			$table->foreign('brand_id', 'brand_id_products')->references('id')->on('brands')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('category_id', 'category_id')->references('id')->on('categories')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('unit_id', 'unit_id_products')->references('id')->on('units')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('unit_sale_id', 'unit_id_sales')->references('id')->on('units')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('unit_purchase_id', 'unit_purchase_products')->references('id')->on('units')->onUpdate('RESTRICT')->onDelete('RESTRICT');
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
		Schema::drop('products');
	}

}
