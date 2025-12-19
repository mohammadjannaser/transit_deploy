<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

class MoneyAccountTrigger extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS after_money_account_transaction_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS after_money_account_transaction_update");
        DB::unprepared("DROP TRIGGER IF EXISTS after_money_account_transaction_delete");

           // Drop existing stored procedures if they exist
           DB::unprepared("DROP PROCEDURE IF EXISTS UpdateMoneyAccountBalance");


        // Create stored procedure to update money account amount
        DB::unprepared("
            CREATE PROCEDURE UpdateMoneyAccountBalance(IN account_id INT)
            BEGIN
                DECLARE received_total DECIMAL(15,2) DEFAULT 0;
                DECLARE paid_total DECIMAL(15,2) DEFAULT 0;
                DECLARE new_balance DECIMAL(15,2);

                -- Optimize by using a single query with conditional aggregation
                SELECT
                    COALESCE(SUM(CASE WHEN debit_or_credit= 'ReceiveMoney' THEN amount ELSE 0 END), 0),
                    COALESCE(SUM(CASE WHEN debit_or_credit= 'PayMoney' THEN amount ELSE 0 END), 0)
                INTO received_total, paid_total
                FROM money_account_statements
                WHERE money_account_id = account_id
                AND deleted_at IS NULL;


                -- Calculate new amount
                SET new_balance = received_total - paid_total;

                -- Update money account amount
                UPDATE money_accounts
                SET amount = new_balance
                WHERE id = account_id;
            END;
        ");

         // Create INSERT trigger
    DB::unprepared("
         CREATE TRIGGER after_money_account_transaction_insert
         AFTER INSERT ON money_account_statements
         FOR EACH ROW
         BEGIN
             CALL UpdateMoneyAccountBalance(NEW.money_account_id);
         END;
     ");

     // Create UPDATE trigger
     DB::unprepared("
         CREATE TRIGGER after_money_account_transaction_update
         AFTER UPDATE ON money_account_statements
         FOR EACH ROW
         BEGIN
             CALL UpdateMoneyAccountBalance(OLD.money_account_id);
             CALL UpdateMoneyAccountBalance(NEW.money_account_id);
         END;
     ");

     // Create DELETE trigger
     DB::unprepared("
         CREATE TRIGGER after_money_account_transaction_delete
         AFTER DELETE ON money_account_statements
         FOR EACH ROW
         BEGIN
             CALL UpdateMoneyAccountBalance(OLD.money_account_id);
         END;
     ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers
        DB::unprepared("DROP TRIGGER IF EXISTS after_money_account_transaction_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS after_money_account_transaction_update");
        DB::unprepared("DROP TRIGGER IF EXISTS after_money_account_transaction_delete");

        // Drop stored procedures
        DB::unprepared("DROP PROCEDURE IF EXISTS UpdateMoneyAccountBalance");
    }
}
