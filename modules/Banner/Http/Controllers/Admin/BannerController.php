<?php

namespace Modules\Banner\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Banner\Entities\Banner;
use Modules\Banner\Http\Requests\StoreBannerRequest;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Entities\Media;
use Modules\Media\Http\Requests\StoreMediaRequest;
use Modules\Media\Http\Resources\MediaResource;
use Modules\Media\Services\MediaService;

class BannerController extends Controller
{


    public function index()
    {
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StoreBannerRequest $request)
    {
        Banner::create([
            'url' => $request->file('image')->store('', ['disk' => 'banners']),
            'ad_id' => $request->ad_id
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Banner $banner)
    {
        $banner->delete();
    }
}
