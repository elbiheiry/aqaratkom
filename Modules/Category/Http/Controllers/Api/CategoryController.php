<?php

namespace Modules\Category\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Category\Http\Resources\CategoryResource;
use Modules\Category\Services\CategoriesService;

class CategoryController extends Controller
{
    public function __invoke()
    {
        return CategoryResource::collection(CategoriesService::getAll());
    }
}