<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToSettingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table((new Setting())->getTable(), function (Blueprint $table) {
            // add column limit_user to setting table
            $table->integer('limit_user')->default(-1)->after('is_unique_product_identifier_set');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table((new Setting())->getTable(), function (Blueprint $table) {
            // drop column limit_user from setting table
            $table->dropColumn('limit_user');
        });
        
    }
}
