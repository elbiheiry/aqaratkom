<?php

namespace Modules\Users\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Modules\Ad\Entities\AdFilter;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\MarketersFilterRequest;
use Modules\Auth\Services\MarketerProfileService;
use Modules\Category\Services\CategoriesService;
use Modules\City\Services\CitiesService;

class MarketersController extends Controller
{

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(MarketersFilterRequest $request)
    {
        $marketerService = new MarketerProfileService();
        $marketers = $marketerService->getAll($request);

        return view('users::front.marketers', \compact('marketers'));
    }
    public function show(User $marketer)
    {
        abort_if(!$marketer->hasRole('marketer'), 404);
        $categories = CategoriesService::getAll();
        $filters = AdFilter::select(['name', 'group', 'values'])->get()->groupBy('group')->toArray();
        $cities = CitiesService::getAll();

        return view('users::front.marketer-ads', \compact('marketer', 'categories', 'filters', 'cities'));
    }
}
