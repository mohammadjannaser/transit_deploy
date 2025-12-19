<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ConvertToDefaultCurrency extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop existing function if it exists
        DB::unprepared("DROP FUNCTION IF EXISTS ConvertToDefaultCurrency");

        // Create function to convert currency amounts
        DB::unprepared("
            CREATE FUNCTION ConvertToDefaultCurrency(
                p_amount DECIMAL(16,2),
                p_from_currency_id INT
            ) 
            RETURNS DECIMAL(16,2)
            DETERMINISTIC
            BEGIN
                DECLARE v_from_rate DECIMAL(15,2) DEFAULT 0;
                DECLARE v_to_rate DECIMAL(15,2) DEFAULT 0;
                DECLARE v_to_currency_id INT;
                DECLARE v_converted_amount DECIMAL(16,2) DEFAULT 0;

                -- Get the default currency ID and rate
                SELECT id, rate INTO v_to_currency_id, v_to_rate  FROM currencies  WHERE default_currency = 1  LIMIT 1;

                -- Get the conversion rate for the source currency
                SELECT rate INTO v_from_rate FROM currencies WHERE id = p_from_currency_id LIMIT 1;

                -- Calculate the converted amount
                SET v_converted_amount = (p_amount / v_from_rate) * v_to_rate;

                -- Return the converted amount
                RETURN v_converted_amount;
            END;
        ");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop function
        DB::unprepared("DROP FUNCTION IF EXISTS ConvertToDefaultCurrency");
    }
}