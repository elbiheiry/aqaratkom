<?php

namespace Modules\Category\Services;

use Modules\Category\Entities\Category;

class CategoriesService
{
    public static function getAll()
    {
        return Category::select(['id', 'name', 'is_building', 'icon'])->get();
    }
}