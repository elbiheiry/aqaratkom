<?php

namespace Modules\Auction\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Http\Requests\BidRequest;
use Modules\Auction\Services\BidService;
use Modules\Auction\Transformers\BidRequestResource;
use Modules\Auction\Transformers\BidResource;
use Symfony\Component\HttpFoundation\Response;

class BidRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $status = $request->validate(['status' => 'required|string|in:approved,declined,pending,closed'], $request->all());
        return BidRequestResource::collection(BidService::getUserBidRequests(auth()->user(), $status));    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     */
    public function store(BidRequest $request, Auction $auction)
    {
        $bidRequest =  new BidResource(BidService::createBidRequest($auction, auth()->user(), $request->all()));
        return response(
            [
                "message" => __('messages.bid_request_request_created_successfully'),
                "bid" => $bidRequest
            ],
            Response::HTTP_CREATED
        );
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
