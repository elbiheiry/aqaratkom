<?php

namespace Modules\EstateRequest\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\City\Entities\City;
use Modules\EstateRequest\Entities\EstateRequest;
use Modules\EstateRequest\Services\EstateRequestService;

class EstateRequestController extends Controller
{
    public function __construct(private EstateRequestService $service)
    {
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index($type)
    {
        $requests = EstateRequest::query()
            ->with(['user:id,name', 'city:id,name', 'category:id,name'])
            ->statusFilter($type)
            ->latest('id')
            ->paginate(10);

        return view('estaterequest::index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('estaterequest::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param EstateRequest $estateRequest
     * @return Renderable
     */
    public function show(EstateRequest $estateRequest)
    {
        return view('estaterequest::show', compact('estateRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param EstateRequest $estateRequest
     * @return Renderable
     */
    public function edit(EstateRequest $estateRequest)
    {
        $cities = City::all();

        return view('estaterequest::edit', compact('estateRequest', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param EstateRequest $estateRequest
     * @return Renderable
     */
    public function update(Request $request, EstateRequest $estateRequest)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'nationality_id' => 'required|numeric|min:1|digits:10',
            'birth_date' => 'required|date',
            'type' => 'required|string|in:rent,sell',
            'description' => 'required|string|max:10000',
            'city_id' => 'required|numeric|min:1|exists:cities,id',
            'price' => 'required|numeric|min:1|max:4',
            'area' => 'required|numeric|min:1'
        ]);

        $estateRequest->update($request->all());

        return success_update('estaterequest.index', ['type' => $estateRequest->status]);
    }

    /**
     * Remove the specified resource from storage.
     * @param EstateRequest $estateRequest
     * @return Renderable
     */
    public function destroy(EstateRequest $estateRequest)
    {
        $status = $estateRequest->status;
        $estateRequest->delete();

        return redirect_response('success', __('messages.success_delete'), "dashboard.estaterequest.index", ['type' => $status]);
        // return success_delete('estaterequest.index', ['type' => $estateRequest->status]);
    }

    /**
     * Remove the specified resource from storage.
     * @param EstateRequest $estateRequest
     * @return Renderable
     */
    public function confirmRequest(EstateRequest $estateRequest)
    {
        $estateRequest->update([
            'status' => 'approved'
        ]);

        return success_update('estaterequest.index', ['type' => $estateRequest->status]);
    }
}
