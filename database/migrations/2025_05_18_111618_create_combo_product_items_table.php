<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComboProductItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('combo_product_items', function (Blueprint $table) {
           
            $table->unsignedBigInteger('combo_product_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity')->default(1);
            $table->decimal('cost_percentage', 10, 2)->default(0);
            $table->decimal('price_percentage', 10, 2)->default(0);
            $table->timestamps();

            // // Composite primary key (optional)
            $table->primary(['combo_product_id', 'product_id']);
      
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('combo_product_items');
    }
}