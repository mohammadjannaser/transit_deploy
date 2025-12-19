<?php

use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCargoTable extends Migration
{
    public function up(): void
    {
        Schema::create('cargo', function (Blueprint $table) {
            $table->id();

            $table->date('send_date');

            // FK: people (supplier, consignee)
            $table->foreignId('supplier_id')
                  ->constrained('people')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('cargo_id')
                  ->nullable()
                  ->constrained('people')
                  ->cascadeOnUpdate(); // nullable FK -> null on delete

            // ALTER TABLE cargo MODIFY builti_number VARCHAR(50);
            $table->string('builti_number', 50)->nullable();
            $table->unsignedDecimal('quantity', 20, 2);

            $table->integer('unit_id')->nullable();

            $table->enum('status', ['pending', 'received'])->default('pending');

            $table->date('received_date')->nullable();
            $table->text('description')->nullable();

            $table->integer('user_id');

    
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargo');
    }
}
