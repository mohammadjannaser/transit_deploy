<?php

use App\Models\Currency;
use App\Models\MoneyAccount;
use App\Models\People;
use App\Models\PeopleAccount;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeopleStatementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('people_statements', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Currency::class);
            $table->foreignIdFor(People::class);
            $table->foreignIdFor(PeopleAccount::class)->nullable();
            $table->foreignIdFor(Warehouse::class)->nullable();
            $table->foreignIdFor(MoneyAccount::class)->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('type');
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->unsignedDecimal('amount',20,2);
            $table->unsignedDecimal('rate',20,2);
            $table->string('debit_or_credit')->nullable();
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
        Schema::dropIfExists('people_statements');
    }
}
