<?php

use Modules\Category\Entities\Category;
use Modules\Category\Services\CategoriesService;


uses(Tests\TestCase::class);
test('test_cities_service_return_all_cities', function () {
    $this->assertCount(Category::all()->count(), CategoriesService::getAll()->toArray());
});