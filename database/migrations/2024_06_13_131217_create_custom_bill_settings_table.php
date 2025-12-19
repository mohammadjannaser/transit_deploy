<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomBillSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_bill_settings', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->integer('id', true);
            $table->string('note_customer', 192)->default('Thank You For Shopping With Us . Please Come Again');
            $table->boolean('show_qty')->default(1);
            $table->boolean('show_unit')->default(1);
            $table->boolean('show_price')->default(1);
            $table->boolean('show_sub_total')->default(1);
            $table->boolean('show_net_total')->default(1);
            $table->boolean('show_shiping')->default(1);
            $table->boolean('show_discount')->default(1);
            $table->boolean('show_bill_total')->default(1);
            $table->boolean('show_bill_paid')->default(1);
            $table->boolean('show_current_remains')->default(1);
            $table->boolean('show_previous_remains')->default(1);
            $table->boolean('show_total_remains')->default(1);
            $table->boolean('show_phone')->default(1);
            $table->boolean('show_address')->default(1);
            $table->boolean('show_email')->default(1);
            $table->boolean('show_customer')->default(1);
            $table->boolean('show_barcode')->default(1);
            $table->boolean('show_expiry_date')->default(0);
            $table->boolean('show_batch_no')->default(0);
            $table->boolean('show_category')->default(0);
            $table->boolean('show_brand')->default(0);
            $table->boolean('show_note')->default(1);
            $table->boolean('show_created_by')->default(1);
            $table->boolean('show_manufacture_date')->default(0);
            $table->boolean('show_generic_name')->default(0);
            $table->timestamps(6);
            $table->softDeletes();
        });

        // Insert some stuff
        DB::table('custom_bill_settings')->insert(
            array(
                'id' => 1,
                'note_customer' => 'Thank You For Shopping With Us . Please Come Again',
                'show_qty' => 1,
                'show_unit' => 1,
                'show_price' => 1,
                'show_sub_total' => 1,
                'show_net_total' => 1,
                'show_shiping' => 1,
                'show_discount' => 1,
                'show_bill_total' => 1,
                'show_bill_paid' => 1,
                'show_current_remains' => 1,
                'show_previous_remains' => 1,
                'show_total_remains' => 1,
                'show_phone' => 1,
                'show_address' => 1,
                'show_email' => 1,
                'show_barcode' => 1,
                'show_expiry_date' => 0,
                'show_batch_no' => 0,
                'show_category' => 0,
                'show_brand' => 0,
                'show_note' => 1,
                'show_created_by' => 1,
       
                
            )

        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('custom_bill_settings');
    }
}
