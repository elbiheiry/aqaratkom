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
            [
                'name' => 'القاهرة',
                'lat' => 30.0444,
                'long' => 31.2357
            ],
            [
                'name' => 'الإسكندرية',
                'lat' => 31.2001,
                'long' => 29.9187
            ],
            [
                'name' => 'الجيزة',
                'lat' => 30.0131,
                'long' => 31.2089
            ],
            [
                'name' => 'بورسعيد',
                'lat' => 31.2653,
                'long' => 32.3019
            ],
            [
                'name' => 'السويس',
                'lat' => 29.9668,
                'long' => 32.5498
            ],
            [
                'name' => 'الأقصر',
                'lat' => 25.6872,
                'long' => 32.6396
            ],
            [
                'name' => 'أسوان',
                'lat' => 24.0889,
                'long' => 32.8998
            ],
            [
                'name' => 'أسيوط',
                'lat' => 27.1807,
                'long' => 31.1837
            ],
            [
                'name' => 'الغردقة',
                'lat' => 27.2579,
                'long' => 33.8116
            ],
            [
                'name' => 'دمنهور',
                'lat' => 31.0341,
                'long' => 30.4685
            ],
            [
                'name' => 'بني سويف',
                'lat' => 29.0661,
                'long' => 31.0994
            ],
            [
                'name' => 'المنصورة',
                'lat' => 31.0364,
                'long' => 31.3807
            ],
            [
                'name' => 'دمياط',
                'lat' => 31.4165,
                'long' => 31.8133
            ],
            [
                'name' => 'الفيوم',
                'lat' => 29.3102,
                'long' => 30.8418
            ],
            [
                'name' => 'طنطا',
                'lat' => 30.7857,
                'long' => 31.0004
            ],
            [
                'name' => 'الإسماعيلية',
                'lat' => 30.5965,
                'long' => 32.2715
            ],
            [
                'name' => 'كفر الشيخ',
                'lat' => 31.3032,
                'long' => 30.9237
            ],
            [
                'name' => 'مرسى مطروح',
                'lat' => 31.3542,
                'long' => 27.2373
            ],
            [
                'name' => 'المنيا',
                'lat' => 28.0907,
                'long' => 30.7618
            ],
            [
                'name' => 'شبين الكوم',
                'lat' => 30.5542,
                'long' => 31.0097
            ],
            [
                'name' => 'الخارجة',
                'lat' => 25.5858,
                'long' => 29.3395
            ],
            [
                'name' => 'العريش',
                'lat' => 31.1310,
                'long' => 33.7984
            ],
            [
                'name' => 'بنها',
                'lat' => 30.4628,
                'long' => 31.1848
            ],
            [
                'name' => 'قنا',
                'lat' => 26.1551,
                'long' => 32.7160
            ],
            [
                'name' => 'الزقازيق',
                'lat' => 30.5849,
                'long' => 31.5020
            ],
            [
                'name' => 'سوهاج',
                'lat' => 26.5600,
                'long' => 31.6959
            ],
            [
                'name' => 'شرم الشيخ',
                'lat' => 27.9158,
                'long' => 34.3299
            ]
        ];

        City::insert($cities);
    }
}
