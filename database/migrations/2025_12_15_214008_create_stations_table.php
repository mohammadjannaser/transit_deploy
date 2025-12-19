<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedSmallInteger('estimated_days')->default(1);
            $table->unsignedSmallInteger('order');
            $table->unsignedDecimal('percentage', 5, 2)->default(0.00);
            $table->enum('transport_mode', ['road', 'sea', 'air']);
            $table->enum('location', ['start_point', 'on_the_way', 'end_point']);
            
            $table->timestamps();
            $table->softDeletes(); // Added for better data management
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stations');
    }
}