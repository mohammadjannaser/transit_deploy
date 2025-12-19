<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_bills', function (Blueprint $table) {
            $table->id();
            $table->string('header_image')->nullable();
            $table->string('footer_image')->nullable();
            $table->boolean('bill_type')->default(false);
            $table->text('custom_text1')->nullable();
            $table->text('custom_text2')->nullable();
            $table->text('custom_text3')->nullable();
            $table->text('custom_text4')->nullable();
            $table->text('custom_text5')->nullable();

            // $table->string('note_customer', 192)->default('Thank You For Shopping With Us . Please Come Again');
            // $table->boolean('show_qty')->default(1);
            // $table->boolean('show_unit')->default(1);
            // $table->boolean('show_price')->default(1);
            // $table->boolean('show_sub_total')->default(1);
            // $table->boolean('show_net_total')->default(1);
            // $table->boolean('show_shiping')->default(1);
            // $table->boolean('show_discount')->default(1);
            // $table->boolean('show_bill_total')->default(1);
            // $table->boolean('show_bill_paid')->default(1);
            // $table->boolean('show_current_remains')->default(1);
            // $table->boolean('show_previous_remains')->default(1);
            // $table->boolean('show_total_remains')->default(1);
            // $table->boolean('show_phone')->default(1);
            // $table->boolean('show_address')->default(1);
            // $table->boolean('show_email')->default(1);
            // $table->boolean('show_customer')->default(1);
            // $table->boolean('show_barcode')->default(1);
            // $table->boolean('show_expiry_date')->default(1);
            // $table->boolean('show_batch_no')->default(1);
            // $table->boolean('show_category')->default(1);
            // $table->boolean('show_brand')->default(1);
            // $table->boolean('show_note')->default(1);
            // $table->boolean('show_created_by')->default(1);
            // $table->boolean('show_manufacture_date')->default(1);
            // $table->boolean('show_generic_name')->default(0);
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
        Schema::dropIfExists('system_bills');
    }
}
