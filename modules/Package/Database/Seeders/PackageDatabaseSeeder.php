<?php

namespace Modules\Package\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Package\Entities\Package;
use Modules\Package\Enums\PackageFeatureTypeEnum;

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
                'user_type' => 'customer'
            ],
            [
                'title' => 'المميزة',
                'price' => 1500,
                'months' => 12,
                'user_type' => 'customer'
            ],
            [
                'title' => 'البريميوم',
                'price' => 1500,
                'months' => 12,
                'user_type' => 'customer'
            ],
        ]);
        $packages = Package::all();
        $packages->each(function ($package) {
            $package->features()->createMany([
                [
                    'title' => __('features.ad_feature_count'),
                    'type' => PackageFeatureTypeEnum::AdFeature->value,
                    'value' => [
                        'count' => 1,
                        'days' => 3,
                    ],
                ],

                [
                    'title' => __('features.ads_count'),
                    'type' => PackageFeatureTypeEnum::NormalAds->value,
                    'value' => [
                        'count' => 10,
                    ],
                ],
            ]);
        });
        // $this->call("OthersTableSeeder");
    }
}
