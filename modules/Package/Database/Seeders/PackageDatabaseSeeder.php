<?php

namespace Modules\Package\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Package\Entities\Package;

class PackageDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        Package::insert([
            [
                'title' => 'الاساسية',
                'price' => 1500,
                'months' => 12,
            ], [
                'title' => 'المميزة',
                'price' => 1500,
                'months' => 12,
            ],
            [
                'title' => 'البريميوم',
                'price' => 1500,
                'months' => 12,
            ],
        ]);
        // $this->call("OthersTableSeeder");
    }
}
