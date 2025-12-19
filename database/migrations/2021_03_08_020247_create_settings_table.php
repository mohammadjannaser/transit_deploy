<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('settings', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->string('email', 191);
			$table->integer('currency_id')->nullable()->index('currency_id');
			$table->unsignedBigInteger('people_id');
			$table->string('CompanyName');
			$table->string('CompanyPhone');
			$table->string('CompanyAdress');
			$table->foreign('currency_id', 'currency_id')->references('id')->on('currencies')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->string('logo', 191)->nullable();
			$table->string('developed_by', 192)->default('elite valley');
			$table->string('footer', 192)->default('Elitebook - Ultimate Inventory With POS');
			$table->integer('warehouse_id')->nullable()->index('warehouse_id');
			$table->string('default_language', 192)->default('en');
			$table->boolean('is_invoice_footer')->default(0);
            $table->string('invoice_footer', 192)->nullable();
			$table->boolean('is_expiryDate_set')->default(false);
			$table->boolean('is_batch_no_set')->default(false);
			$table->date('expiration_date')->nullable();
            $table->boolean('is_manufactureDate_set')->default(false);
            $table->boolean('is_negative_warehouse')->default(true);
			$table->string('custom_unique_number1')->nullable();
            $table->string('custom_unique_number2')->nullable();
            $table->string('custom_unique_number3')->nullable();
            $table->boolean('is_unique_product_identifier_set')->default(false);
			$table->foreign('warehouse_id', 'settings_warehouse_id')->references('id')->on('warehouses')->onUpdate('RESTRICT')->onDelete('RESTRICT');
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
		Schema::drop('settings');
	}

}
