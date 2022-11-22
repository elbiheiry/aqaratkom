<?php

namespace Modules\Auction\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Services\AuctionService;
use Modules\Auction\Transformers\AuctionResource;

class AuctionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Illuminate\Support\Facades\Response
     */
    public function index(Request $request)
    {
        $closed = $request->validate(['closed' => 'string']);
        return AuctionResource::collection(AuctionService::getAll($closed))->collection;
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Illuminate\Support\Facades\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param string $uuid
     * @return Illuminate\Support\Facades\Response
     */
    public function show(Auction $auction)
    {
        return new AuctionResource($auction);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Illuminate\Support\Facades\Response
     */
    public function edit($id)
    {
        // 
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Illuminate\Support\Facades\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Illuminate\Support\Facades\Response
     */
    public function destroy($id)
    {
        //
    }
}
