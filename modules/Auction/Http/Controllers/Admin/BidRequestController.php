<?php

namespace Modules\Auction\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auction\Entities\Bid;
use Modules\Auction\Entities\BidRequest;

class BidRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $requests = Bid::select([
            'id', 'phone',
            'national_number',
            'status',
            'auction_id',
            'name'
        ])
            ->with([
                'auction' => fn ($query) => $query->select(['id', 'estate_id']),
                'auction.estate' => fn ($query) => $query->select(['id', 'title']),
            ])
            ->status('pending')
            ->paginate();
        return view('auction::admin.bid-requests.index', \compact('requests'));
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