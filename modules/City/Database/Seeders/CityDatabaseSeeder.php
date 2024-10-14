<?php

namespace Modules\City\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\City\Entities\City;

class CityDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $cities = [
            ['name' => 'القاهرة', 'lat' => 30.0444, 'long' => 31.2357],
            ['name' => 'الجيزة', 'lat' => 30.0131, 'long' => 31.2089],
            ['name' => 'الأسكندرية', 'lat' => 31.2001, 'long' => 29.9187],
            ['name' => 'الدقهلية', 'lat' => 31.0364, 'long' => 31.3807],
            ['name' => 'البحر الأحمر', 'lat' => 27.2579, 'long' => 33.8116],
            ['name' => 'البحيرة', 'lat' => 30.8277, 'long' => 30.4377],
            ['name' => 'الفيوم', 'lat' => 29.3092, 'long' => 30.8428],
            ['name' => 'الغربية', 'lat' => 30.8754, 'long' => 31.0335],
            ['name' => 'الإسماعلية', 'lat' => 30.5965, 'long' => 32.2715],
            ['name' => 'المنوفية', 'lat' => 30.5645, 'long' => 30.9861],
            ['name' => 'المنيا', 'lat' => 28.1099, 'long' => 30.7503],
            ['name' => 'القليوبية', 'lat' => 30.2256, 'long' => 31.1981],
            ['name' => 'الوادي الجديد', 'lat' => 25.4580, 'long' => 30.5461],
            ['name' => 'السويس', 'lat' => 29.9668, 'long' => 32.5498],
            ['name' => 'اسوان', 'lat' => 24.0889, 'long' => 32.8998],
            ['name' => 'بني سويف', 'lat' => 29.0661, 'long' => 31.0994],
            ['name' => 'بورسعيد', 'lat' => 31.2653, 'long' => 32.3019],
            ['name' => 'دمياط', 'lat' => 31.4175, 'long' => 31.8144],
            ['name' => 'الشرقية', 'lat' => 30.7326, 'long' => 31.7048],
            ['name' => 'كفر الشيخ', 'lat' => 31.3081, 'long' => 30.8048],
            ['name' => 'مطروح', 'lat' => 31.3547, 'long' => 27.2373],
            ['name' => 'الأقصر', 'lat' => 25.6872, 'long' => 32.6396],
            ['name' => 'قنا', 'lat' => 26.1642, 'long' => 32.7267],
            ['name' => 'سوهاج', 'lat' => 26.5591, 'long' => 31.6953],
            ['name' => 'شمال سيناء', 'lat' => 30.4792, 'long' => 33.7802],
            ['name' => 'جنوب سيناء', 'lat' => 29.3102, 'long' => 34.2153],
            ['name' => 'اسيوط', 'lat' => 27.1803, 'long' => 31.1837],
        ];


        City::insert($cities);
    }
}
