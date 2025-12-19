<?php

use App\Models\Currency;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeopleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('people', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->foreignIdFor(Currency::class)->nullable();
            $table->string('email', 192)->nullable();
            $table->string('address')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('company_name')->nullable();
            $table->string('image')->nullable();
            $table->string('type');
            $table->string('kata_number')->nullable();
            $table->string('previous_address')->nullable();
			$table->string('tazkiraNo')->nullable();
            
            $table->unsignedDecimal('salary')->nullable();
			$table->string('personal_document')->nullable();
            $table->string('tazkira_document')->nullable();
            $table->string('other_document')->nullable();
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
        Schema::dropIfExists('people');
    }
}
