<?php

namespace Modules\Ad\Http\Controllers\Api;

use App\Services\TakamolatService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Http\Requests\Api\AdDetailsRequest;
use Modules\Ad\Http\Requests\AdMarketingLicenseRequest;
use Modules\Ad\Services\AdDetailsService;
use Modules\Estate\Services\EstateService;

class AdDetailsController extends Controller
{
    public function __construct(private AdDetailsService $service)
    {
    }
    public function getDetails(AdMarketingLicenseRequest $request)
    {
        //validate with api of ministry of housing
        $isUsed = DB::table('ads')->where('license_number', $request->get('license_number'))->exists();
        abort_if($isUsed, 422, __('messages.license_is_used_before'));
        $detailsService = new AdDetailsService();
        $result = TakamolatService::createRequest2(
            $request->license_number,
            $request->nationality_number,
            $request->nationality_type == 'marketer' ? 1 : 2
        );
        if ($result['success']) {
            return \response()->json([
                'details' => $this->service->formatShowDetails($result['body']),
            ]);
        } else {
            return \response()->json([
                'message' => $result['message']
            ], 400);
        }
    }


    public function storeAd(AdDetailsRequest $request)
    {
        //check on takamolat , check on subscription
        $isUsed = DB::table('ads')->where('license_number', $request->get('license_number'))->exists();
        abort_if($isUsed, 422, __('messages.license_is_used_before'));
        $result = TakamolatService::createRequest2(
            $request->license_number,
            $request->nationality_number,
            $request->nationality_type == 'marketer' ? 1 : 2
        );
        if ($result['success']) {
            try {
                DB::beginTransaction();
                $estate = $this->service->formatEstateDetails($result['body'], $request->validated());
                $estateService = new EstateService();
                $estateService->moveMedia($estate, $request->media);
                $ad = $this->service->format($result['body'], $estate->id);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                dd($e);
                return \response()->json([
                    'message' => __('messages.something_happened')
                ], 400);
            }
            $this->service->formatShowDetails($result['body']);
        } else {
            return \response()->json([
                'message' => $result['message']
            ], 400);
        }
    }
}
