<?php

namespace Modules\Category\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Category\Entities\Category;
use Modules\Estate\Entities\EstateAttribute;

class CategoryAttributeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Category $category)
    {
        $category->load([
            'attributes' => fn ($query) => $query->select(['id', 'category_id', 'name', 'type']),
            'attributes.values' => fn ($query) => $query->select(['id', 'estate_attribute_id', 'value'])
        ]);
        $attributes = $category->attributes;
        return view('category::attributes', compact('attributes', 'category'));
    }



    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request, Category $category)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Category $category, EstateAttribute $attribute)
    {
    }
}