<?php

use App\Models\Currency;
use App\Models\MoneyAccount;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMoneyAccountStatementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('money_account_statements', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->foreignIdFor(Currency::class);
            $table->foreignIdFor(MoneyAccount::class);
            $table->string('type');
            $table->date('date');
            $table->date('hijri_date')->nullable();
            $table->unsignedDecimal('amount',20);
            $table->unsignedDecimal('rate');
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
        Schema::dropIfExists('money_account_statements');
    }
}
