<?php

use App\Models\MoneyAccount;
use App\Models\Purchase;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippmentCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shippment_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Purchase::class);
            $table->foreignIdFor(MoneyAccount::class);
            $table->foreignIdFor(Warehouse::class);
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->unsignedDecimal('amount');
            $table->unsignedDecimal('rate');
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
        Schema::dropIfExists('shippment_costs');
    }
}
