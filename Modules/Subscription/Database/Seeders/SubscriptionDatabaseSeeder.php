<?php

namespace Modules\Subscription\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Subscription\Entities\Package;

class SubscriptionDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('packages')->insert([
            [
                'name' => 'primary',
                'price' => 300,
                'type' => 'yearly',
                'description' => 'lorem lorem lorem lorem lorem lorem ',
                'created_at' => now()
            ],
            [
                'name' => 'secondary',
                'price' => 200,
                'type' => 'yearly',
                'description' => 'lorem lorem lorem lorem lorem lorem ',
                'created_at' => now()
            ],
            [
                'name' => 'savings',
                'price' => 20,
                'type' => 'monthly',
                'description' => 'lorem lorem lorem lorem lorem lorem ',
                'created_at' => now()
            ],
        ]);
    }
}
