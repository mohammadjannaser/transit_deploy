<?php

use App\Models\People;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_notifications', function (Blueprint $table) {
            $table->softDeletes();
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(People::class)->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('title');
            $table->date('current_date');
            $table->date('current_hijri_date')->nullable();
            $table->date('due_date');
            $table->date('hijri_due_date')->nullable();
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
        Schema::dropIfExists('custom_notifications');
    }
}
