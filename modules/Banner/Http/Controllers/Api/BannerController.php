<?php

namespace Modules\Banner\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Banner\Entities\Banner;
use Modules\Media\Entities\Media;
use Modules\Media\Http\Requests\StoreMediaRequest;
use Modules\Media\Http\Resources\BannerResource;
use Modules\Media\Http\Resources\MediaResource;
use Modules\Media\Services\MediaService;

class BannerController extends Controller
{
    public function __invoke()
    {
        return BannerResource::collection(Banner::with(['ad:id,uuid'])->get());
    }
}
