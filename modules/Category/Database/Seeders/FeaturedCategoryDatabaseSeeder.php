<?php

namespace Modules\Category\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Category\Entities\FeaturedCategory;
use Modules\City\Entities\City;

class FeaturedCategoryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cities = City::all();
        $categories = [];
        foreach ($cities as $city) {
            $categories = \array_merge($categories, [
                ['category_id' => 1, 'city_id' => $city->id, 'background' => 'default/categories/1.png', 'type' => 'sell', 'title' => 'فلل للبيع'],
                ['category_id' => 2, 'city_id' => $city->id, 'background' => 'default/categories/2.png', 'type' => 'sell', 'title' => 'شقق للبيع'],
                ['category_id' => 6, 'city_id' => $city->id, 'background' => 'default/categories/3.png', 'type' => 'sell', 'title' => 'استراحات للبيع'],
                ['category_id' => 8, 'city_id' => $city->id, 'background' => 'default/categories/4.png', 'type' => 'sell', 'title' => 'أراضي للبيع'],
            ]);
        }
        FeaturedCategory::insert($categories);
    }
}
