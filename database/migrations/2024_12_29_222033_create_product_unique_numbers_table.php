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
            $table->foreignIdFor(Warehouse::class)->onUpdate('cascade')->onDelete('cascade');
            $table->foreignIdFor(Product::class)->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->boolean('is_exist')->default(true);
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
