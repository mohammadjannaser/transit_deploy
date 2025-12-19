<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->enum('discount_method',['fixed','percentage'])->default('fixed');
        });   


        DB::table('sales')->update([
            'discount_method' => DB::raw("CASE WHEN discount_symbol = '%' THEN 'percentage' ELSE 'fixed' END")
        ]);

        DB::table('sale_details')->update([
            'discount_method' => DB::raw("CASE WHEN discount_symbol = '%' THEN 'percentage' ELSE 'fixed' END")
        ]);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('discount_method');
          
        });
    }
}
