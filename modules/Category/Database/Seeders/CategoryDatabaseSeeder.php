<?php

namespace Modules\Category\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Category\Entities\Category;

class CategoryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $categories = [
            ['name' => 'فيلا', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'شقة', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'عمارة', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'دوبلكس', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'مزرعة', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'استراحة', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'شاليه', 'icon' => 'icon', 'is_building' => true],
            ['name' => 'أرض', 'icon' => 'icon', 'is_building' => false],
        ];

        Category::insert($categories);
        // $this->call("OthersTableSeeder");
    }
}