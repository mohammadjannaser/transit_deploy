<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      
        DB::table('people')->insert(
            array(
                'id' => 1,
                'name' => 'walk-in-stakeholder',
                'type' => 'customer',
                'email' => 'walk-in-customer@example.com',
                'country' => 'afghanistan',
                'city' => 'kabul',
                'phone' => '123456780',
                'address' => 'karte 4 , kabul',
                'kata_number' => NULL,
                'previous_address' => NULL,
                'tazkiraNo' => NULL,
                // 'tax_number' => NULL,
            )
        );
    }
}
