<?php

namespace Modules\Subscription\Http\Controllers\Front;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\City\Entities\City;
use Modules\Package\Entities\Package;
use Modules\Subscription\Entities\Subscription;
use Modules\Subscription\Http\Requests\StoreSubscriptionRequest;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('subscription::front-end.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $packages = Package::all();
        $cities = City::select(['id', 'name'])->get();
        return view('subscription::front-end.create', \compact('packages', 'cities'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     */
    public function store(StoreSubscriptionRequest $request)
    {
        $request->merge([
            'logo' => \upload_image($request->file('image'), 'companies'),
            'uuid' => Str::uuid(),
            'whatsapp_number' => $request->get('whatsapp'),
        ]);
        DB::transaction(function () use ($request) {
            auth()->user()->companyProfile()->create($request->all());
            $package = Package::find($request->get('package'));
            Subscription::create([
                'user_id' => auth()->id(),
                'package_id' => $package->id,
                'package_name' => $package->title,
                'user_name' => auth()->user()->name,
                'user_phone' => auth()->user()->phone,
                'status' => 'approved',
                'start_at' => now()->toDateString(),
                'end_at' => now()->addMonths($package->months)->toDateString(),
            ]);
        });
        return redirect()->route('front.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     */
    public function show($id)
    {
        return view('subscription::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     */
    public function edit($id)
    {
        return view('subscription::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     */
    public function destroy($id)
    {
        //
    }
}