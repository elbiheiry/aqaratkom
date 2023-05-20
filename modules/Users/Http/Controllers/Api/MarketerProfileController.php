<?php

namespace Modules\Users\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Modules\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Modules\Ad\Services\AdService;
use Modules\Auth\Entities\MarketerProfile;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\CompanyRequest;
use Modules\Auth\Http\Requests\Api\MarketersFilterRequest;
use Modules\Auth\Transformers\AuthUserResource;
use Modules\Auth\Http\Requests\Api\RegisterRequest;
use Modules\Auth\Http\Requests\Api\UpdateCompanyRequest;
use Modules\Auth\Services\CompanyProfileService;
use Modules\Users\Transformers\CompanyShowResource;
use Modules\Ad\Transformers\AdsResource;
use Modules\Auth\Services\MarketerProfileService;
use Modules\Auth\Transformers\MarketerShowResource;
use Modules\Auth\Transformers\MarketersResource;

class MarketerProfileController extends Controller
{

    public function show(User $marketer)
    {
        return new MarketerShowResource($marketer);
    }
    public function index(MarketersFilterRequest $request)
    {
        return MarketersResource::collection(MarketerProfileService::getAll($request));
    }
    public function ads(User $marketer)
    {
        abort_if($marketer->type !== 'marketer', Response::HTTP_NOT_FOUND);

        $adService = new AdService();
        $ads = $adService->getUserAds($marketer->id, 'approved');

        foreach ($ads->items() as $ad) {
            $ad->owner = $marketer;
        }
        return AdsResource::collection($ads);
    }
}
