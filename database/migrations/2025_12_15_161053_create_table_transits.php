<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableTransits extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transits', function (Blueprint $table) {
            $table->id();

            $table->date('start_date')->nullable();
            $table->date('arrival_date')->nullable();
            
            $table->date('estimated_arrival_date')->nullable();
            $table->unsignedSmallInteger('current_station_id')->default(1);
            
            $table->string('importer', 50)->nullable();
            $table->string('exporter', 50)->nullable();

            $table->string('invoice_number', 50)->nullable();
            $table->string('serial_number', 50);
            $table->string('track_number', 50);
            
            $table->unsignedDecimal('quantity', 20, 2)->default(1);
            $table->enum('status', ['pending', 'departured', 'arrived', 'delayed', 'cancelled','completed'])->default('pending');
            $table->text('description')->nullable();

            $table->integer('created_by');
            $table->integer('updated_by');
            $table->integer('deleted_by');

    
            $table->timestamps();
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
        Schema::dropIfExists('transits');
    }
}
