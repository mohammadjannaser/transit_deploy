<?php

use App\Models\Client;
use App\Models\Currency;
use App\Models\MoneyAccount;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rents', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Currency::class);
            $table->foreignIdFor(MoneyAccount::class);
            $table->foreignIdFor(Warehouse::class);
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->date('to_date');
            $table->date('to_hijri_date')->nullable();;
            $table->string('Ref', 192);
            $table->float('grand_total', 10, 0)->default(0);
            $table->float('paid_amount', 10, 0)->default(0);
            $table->float('pre_paid', 10, 0)->default(0)->nullable();
			$table->string('status');
			$table->unsignedBigInteger('charges')->nullable();
			$table->text('description')->nullable();
			$table->string('custom_bill_number')->nullable();
            $table->float('rate');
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
        Schema::dropIfExists('rents');
    }
}
