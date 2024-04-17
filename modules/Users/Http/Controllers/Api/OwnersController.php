<?php

namespace Modules\Users\Http\Controllers\Api;

use App\Helpers\JsonResponseMessages;
use Modules\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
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
use Modules\Auth\Transformers\OwnerShowResource;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Subscription\Entities\MarketerContact;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Users\Transformers\MarketerContactResource;

class OwnersController extends Controller
{

    public function show(User $owner)
    {
        return new OwnerShowResource($owner);
    }
    public function ads(User $owner)
    {
        abort_if($owner->type !== 'owner', Response::HTTP_NOT_FOUND);

        $adService = new AdService();
        $ads = $adService->getUserAds($owner->id, 'approved');

        foreach ($ads->items() as $ad) {
            $ad->owner = $owner;
        }
        return AdsResource::collection($ads);
    }
}