<?php

namespace Modules\Page\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Page\Entities\Page;
use Modules\Page\Transformers\PageShowResource;

class PageController extends Controller
{



    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show(Page $page)
    {
        return new PageShowResource($page);
    }
    public function details()
    {
        \abort_if(is_null(request('page')), 404);
        $page = Page::query()->where('slug', request('page'))->firstOrFail();
        return new PageShowResource($page);
    }
}
