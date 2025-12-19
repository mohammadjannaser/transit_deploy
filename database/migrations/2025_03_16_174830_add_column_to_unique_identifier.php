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
            $table->foreignIdFor(Warehouse::class)->onUpdate('cascade')->onDelete('cascade');
            $table->foreignIdFor(Product::class)->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->boolean('is_exist')->default(true);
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
