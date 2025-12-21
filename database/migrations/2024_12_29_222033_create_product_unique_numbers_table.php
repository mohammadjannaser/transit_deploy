<?php

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductUniqueNumbersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_unique_numbers', function (Blueprint $table) {
        $table->id();

        $table->string('custom_unique_number1')->index()->nullable();
        $table->string('custom_unique_number2')->index()->nullable();
        $table->string('custom_unique_number3')->index()->nullable();

        // Correct foreign key columns
        $table->integer('warehouse_id');
        $table->integer('product_id');
        $table->integer('product_variant_id')->nullable();

        $table->boolean('is_exist')->default(true);

        // Foreign key constraints
        $table->foreign('warehouse_id', 'fk_product_unique_numbers_warehouse')
            ->references('id')->on('warehouses')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        $table->foreign('product_id', 'fk_product_unique_numbers_product')
            ->references('id')->on('products')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        $table->foreign('product_variant_id', 'fk_product_unique_numbers_variant')
            ->references('id')->on('product_variants')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_unique_numbers');
    }
}
