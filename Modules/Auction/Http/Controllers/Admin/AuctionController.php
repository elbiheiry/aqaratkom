<?php

namespace Modules\Auction\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Routing\Controller;
use Modules\Auction\DataTransferObjects\AuctionDto;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Http\Requests\AuctionFilterRequest;
use Modules\Auction\Http\Requests\StoreAuctionRequest;
use Modules\Auction\Services\AuctionService;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City as EntitiesCity;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Filters\City;
use Modules\Estate\Filters\Search;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\LocalMediaService;
use Modules\Media\Services\MediaService;
use Modules\Media\Services\RemoteMediaService;

class AuctionController extends Controller
{

    public function __construct(private MediaService $mediaService)
    {
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(AuctionFilterRequest $request)
    {

        $auctions = AuctionService::getAdminAll();
        return view('auction::admin.auctions.index', compact('auctions'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $categories = Category::select(['id', 'name', 'is_building'])->get();
        $cities = EntitiesCity::select(['id', 'name'])->get();
        return view('auction::admin.auctions.create', compact('cities', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StoreAuctionRequest $request)
    {
        $media = [];
        foreach ($request->file('media') as $file) {
            $mediaDto = new MediaDto($file, 'media');
            $media[] = $this->mediaService->create($mediaDto)->uuid;
        }
        $estateDto = new EstateDto(
            $request->get('estate'),
            $request->get('details'),
            $media,
        );
        $auctionDto = new AuctionDto($request->get('end_at'), $request->get('initial_price'));
        $auctionService = new AuctionService();
        $auctionService->createOrUpdate($auctionDto, $estateDto);

        return \success_add('auction.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Category $category)
    {
        return view('auction::admin.auctions.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(CategoryUpdateRequest $request, Category $category)
    {
        $data = $request->only(['name', 'is_building']);
        if ($request->has('icon'))
            $data['icon'] = \update_image([
                'oldLink'   => $category->icon,
                'icon'      => $request->file('icon'),
                'disk'      => 'categories'
            ]);
        if ($request->has('background'))
            $data['background'] = \update_image([
                'oldLink'   => $category->background,
                'icon'      => $request->file('background'),
                'disk'      => 'categories'
            ]);

        $category->update($data);
        if ($category) {
            return \success_update('category.index');
        }
        abort(500);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Auction $auction)
    {

        $auction->delete();
        return \success_delete('auction.index');
    }
    public function terminate(Auction $auction)
    {
        AuctionService::terminate($auction);
        return \success_update('auction.index');
    }
}