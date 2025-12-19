<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Currency;

class CreateExpensesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('expenses', function(Blueprint $table)
		{
			$table->engine = 'InnoDB';
			$table->integer('id', true);
			$table->date('date');
			$table->date('hijri_date')->nullable();
			$table->string('Ref', 192);
			$table->integer('user_id')->index('expense_user_id');
			$table->integer('expense_category_id')->index('expense_category_id');
			$table->integer('warehouse_id')->index('expense_warehouse_id');
			$table->string('details', 192)->nullable();
			$table->float('amount', 10, 0);
			$table->unsignedBigInteger('money_account_id')->nullable();
			$table->unsignedBigInteger('currency_id')->nullable();
            $table->unsignedDecimal('rate')->nullable();//
			$table->foreign('expense_category_id', 'expense_category_id')->references('id')->on('expense_categories')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('user_id', 'expense_user_id')->references('id')->on('users')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->foreign('warehouse_id', 'expense_warehouse_id')->references('id')->on('warehouses')->onUpdate('RESTRICT')->onDelete('RESTRICT');
			$table->timestamps(6);
			$table->softDeletes();
		});
	}


	/**php artisan make:migration add_currency_id_to_expenses

	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('expenses');
	}

}
