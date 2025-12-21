<?php

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToUniqueIdentifier extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_unique_number_operations', function (Blueprint $table) {
    $table->string('custom_unique_number1')->index()->nullable();
    $table->string('custom_unique_number2')->index()->nullable();
    $table->string('custom_unique_number3')->index()->nullable();

    // Foreign key columns
    $table->integer('warehouse_id');
    $table->integer('product_id');
    $table->integer('product_variant_id')->nullable();

    $table->boolean('is_exist')->default(true);

    // Foreign key constraints
    $table->foreign('warehouse_id', 'fk_puno_warehouse')
        ->references('id')->on('warehouses')
        ->cascadeOnUpdate()
        ->cascadeOnDelete();

    $table->foreign('product_id', 'fk_puno_product')
        ->references('id')->on('products')
        ->cascadeOnUpdate()
        ->cascadeOnDelete();

    $table->foreign('product_variant_id', 'fk_puno_variant')
        ->references('id')->on('product_variants')
        ->cascadeOnUpdate()
        ->cascadeOnDelete();
});


        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_unique_number_operations', function (Blueprint $table) {
            $table->dropColumn('custom_unique_number1');
            $table->dropColumn('custom_unique_number2');
            $table->dropColumn('custom_unique_number3');
            $table->dropColumn('warehouse_id');
            $table->dropColumn('product_id');
            $table->dropColumn('product_variant_id');
            $table->dropColumn('is_exist');
        });
    }
}
