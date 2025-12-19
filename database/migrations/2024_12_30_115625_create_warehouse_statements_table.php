<?php

use App\Models\Currency;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseStatementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_statements', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Currency::class)->nullable();
            $table->foreignIdFor(Warehouse::class);
            $table->foreignIdFor(Product::class);
            $table->foreignIdFor(Unit::class)->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('type');
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->float('quantity',20);
            $table->float('value')->nullable();
            $table->string('add_or_sub')->nullable();
            $table->string('ref')->nullable();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('warehouse_statements');
    }
}
