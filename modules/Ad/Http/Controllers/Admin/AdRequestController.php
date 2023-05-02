<?php

namespace Modules\Ad\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\Entities\AdRequest;
use Modules\Ad\Entities\AdVisit;

class AdRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $visits = AdRequest::with(['city:id,name', 'category:id,name'])->latest()->paginate(15);
        return view('ad::requests', compact('visits'));
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(AdRequest $request)
    {
        $request->delete();
        return \success_delete('ad-request.index');
    }
}