<?php

use App\Models\Currency;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Rent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rent_details', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Rent::class);
            $table->foreignIdFor(Product::class);
            $table->foreignIdFor(ProductVariant::class)->nullable();
            $table->foreignIdFor(Currency::class)->nullable();
            $table->float('cost', 10, 0);
            $table->float('rent_amount', 10, 0);
            $table->float('sub_total', 10, 0);
            $table->float('quantity', 10, 0);
            $table->unsignedBigInteger('rent_unit_id')->nullable();
            $table->string('batch_no')->nullable();
            $table->string('status')->default('sent')->nullable();
            $table->string('imei_number')->nullable();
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
        Schema::dropIfExists('rent_details');
    }
}
