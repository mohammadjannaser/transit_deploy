<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Enum\DateFormat;
use Morilog\Jalali\Jalalian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'id' => 1,
                'email' => 'innovate@elitevalley.af',
                'currency_id' => 1,
                'people_id' => 1,
                'is_invoice_footer' => 0,
                'is_negative_warehouse' => 0,
                'invoice_footer' => Null,
                'warehouse_id' => 1,
                'CompanyName' => 'Elite Valley',
                'CompanyPhone' => '+93730130230',
                'CompanyAdress' => 'karte-4 kabul, afghanistan',
                'footer' => 'Elite Valley - Ultimate Inventory With POS',
                'developed_by' => 'Elite Valley',
                'logo' => 'logo-default.png',
                'date_format' => DateFormat::HIJRI_SHAMSI,
                'expiration_date' => Carbon::now()->addYears(1)->format('Y-m-d'),
            )
        );

        DB::table('units')->insert(
            array(
                'id' => 1,
                'name' => 'Piece',
                'shortName' => 'Piece',
            )
        );
      
        DB::table('system_bills')->insert(
            array(
                'id' => 1,
                'bill_type' => 0,
            )
        );

        DB::table('categories')->insert(
            array(
                'id' => 1,
                'name' => 'Default Category',
            )
        );


        DB::table('money_accounts')->insert([
            [
                'id' => 1,
                'name' => 'Drawer USD',
                'amount' => '0',
                'initial_amount' => '0',
                'currency_id' => '1',
            ]
        ]);
        DB::table('money_account_statements')->insert([
            [
                'id' => 1,
                'money_account_id' => 1,
                'type' => "OpeningBalance",
                'amount' => '0',
                'debit_or_credit'=>'ReceiveMoney',
                'date' => Carbon::now(),
                'created_at' => Carbon::now(),
                'hijri_date' =>Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                'currency_id' => '1',
                'rate'=>1,
            ]
        ]);

        DB::table('people_accounts')->insert([
            [
                'id' => 1,
                'people_id' => 1,
                'name' => "USD",
                'amount' => '0',
                'initial_amount' => '0',
                'date' => Carbon::now(),
                'created_at' => Carbon::now(),
                'hijri_date' =>Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                'currency_id' => '1',
            ]
            
        ]);
        DB::table('people_statements')->insert([
            [
                'id' => 1,
                'people_id' => 1,
                'people_account_id' => 1,
                'type' => "OpeningBalance",
                'amount' => '0',
                'debit_or_credit'=>'PayMoney',
                'date' => Carbon::now(),
                'created_at' => Carbon::now(),
                'hijri_date' =>Jalalian::fromDateTime(Carbon::now())->format('Y/m/d'),
                'currency_id' => '1',
                'rate'=>1,
            ]
        ]);
        
    }
}
