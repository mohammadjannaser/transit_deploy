<?php


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

class PeopleAccountTrigger extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing stored procedures if they exist
        DB::unprepared("DROP PROCEDURE IF EXISTS UpdatePeopleAccountBalance");

        DB::unprepared("DROP TRIGGER IF EXISTS after_people_account_transaction_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS after_people_account_transaction_update");
        DB::unprepared("DROP TRIGGER IF EXISTS after_people_account_transaction_delete");

        // Create stored procedure to update people account balance
        DB::unprepared("
            CREATE PROCEDURE UpdatePeopleAccountBalance(IN account_id INT)
            BEGIN
                DECLARE received_total DECIMAL(15,2) DEFAULT 0;
                DECLARE paid_total DECIMAL(15,2) DEFAULT 0;
                DECLARE new_balance DECIMAL(15,2);

                -- Aggregate received and paid amounts
                SELECT
                    COALESCE(SUM(CASE WHEN debit_or_credit = 'ReceiveMoney' THEN amount ELSE 0 END), 0),
                    COALESCE(SUM(CASE WHEN debit_or_credit = 'PayMoney' THEN amount ELSE 0 END), 0)
                INTO received_total, paid_total
                FROM people_statements
                WHERE people_account_id = account_id
                  AND deleted_at IS NULL;

                -- Calculate new balance
                SET new_balance = paid_total - received_total;

                -- Update people account balance
                UPDATE people_accounts SET amount = new_balance WHERE id = account_id;
            END;
        ");

        // Create INSERT trigger
        DB::unprepared("
            CREATE TRIGGER after_people_account_transaction_insert
            AFTER INSERT ON people_statements
            FOR EACH ROW
            BEGIN
                CALL UpdatePeopleAccountBalance(NEW.people_account_id);
            END;
        ");

        // Create UPDATE trigger
        DB::unprepared("
            CREATE TRIGGER after_people_account_transaction_update
            AFTER UPDATE ON people_statements
            FOR EACH ROW
            BEGIN
                -- If the account ID changed, update both old and new account balances
                IF OLD.people_account_id != NEW.people_account_id THEN
                    CALL UpdatePeopleAccountBalance(OLD.people_account_id);
                    CALL UpdatePeopleAccountBalance(NEW.people_account_id);
                ELSE
                    CALL UpdatePeopleAccountBalance(NEW.people_account_id);
                END IF;

            END;
        ");

        // Create DELETE trigger
        DB::unprepared("
            CREATE TRIGGER after_people_account_transaction_delete
            AFTER DELETE ON people_statements
            FOR EACH ROW
            BEGIN
                CALL UpdatePeopleAccountBalance(OLD.people_account_id);
            END;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers
        DB::unprepared("DROP TRIGGER IF EXISTS after_people_account_transaction_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS after_people_account_transaction_update");
        DB::unprepared("DROP TRIGGER IF EXISTS after_people_account_transaction_delete");

        // Drop stored procedures
        DB::unprepared("DROP PROCEDURE IF EXISTS UpdatePeopleAccountBalance");
    }
}
