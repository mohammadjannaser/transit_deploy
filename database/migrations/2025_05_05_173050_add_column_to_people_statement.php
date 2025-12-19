<?php

use App\Enum\OperationType;
use App\Enum\TransactionType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToPeopleStatement extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('people_statements', function (Blueprint $table) {
            $table->enum('transaction_type', [TransactionType::OPERATION,TransactionType::PAYMENT])->default(TransactionType::OPERATION)->after('record_id');
        });


        DB::table('people_statements')
            ->whereIn('type', [
                OperationType::SALE_PAYMENT,
                OperationType::PURCHASE_PAYMENT,
                OperationType::SALE_RETURN_PAYMENT,
                OperationType::PURCHASE_RETURN_PAYMENT,
                OperationType::PAYMENT_RECEIVED,
                OperationType::PAYMENT_SENT,
                OperationType::INVOICE_EXPENSE_PAYMENT,
                OperationType::PAY_SALARY])
            ->update(['transaction_type' => TransactionType::PAYMENT]);


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('people_statements', function (Blueprint $table) {
            $table->dropColumn('transaction_type');
        });
    }
}
