<?php

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\ProductUniqueNumber;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductUniqueNumberOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_unique_number_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ProductUniqueNumber::class)->onUpdate('cascade')->onDelete('cascade');
            $table->string('operation_type');
            $table->unsignedInteger('operation_id');
            $table->unsignedInteger('operation_details_id');
            $table->string('operation_ref');
            $table->string('note')->nullable();            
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
        Schema::dropIfExists('product_unique_number_operations');
    }
}
