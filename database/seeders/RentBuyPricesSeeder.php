<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Modules\Setting\Entities\Settings;

class RentBuyPricesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Settings::insert([
            [
                'key' => 'rent_price',
                'value' => 50,
                'group' => 'rent_buy_prices',
            ],
            [
                'key' => 'buy_price',
                'value' => 500,
                'group' => 'rent_buy_prices',
            ],
        ]);
        Artisan::call('cache:clear');
    }
}