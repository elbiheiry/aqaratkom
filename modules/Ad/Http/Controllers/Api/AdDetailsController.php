<?php

namespace Modules\Ad\Http\Controllers\Api;

use App\Services\TakamolatService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Http\Requests\AdMarketingLicenseRequest;

class AdDetailsController extends Controller
{
    public function getDetails(AdMarketingLicenseRequest $request)
    { {
            //validate with api of ministry of housing
            $isUsed = DB::table('ads')->where('license_number', $request->get('license_number'))->where('id', '!=', $ad->id)->exists();
            abort_if($isUsed, 422, __('messages.license_is_used_before'));

            $result = TakamolatService::createRequest(
                $request->license_number,
                $request->nationality_number,
                $request->nationality_type == 'marketer' ? 1 : 2
            );
            if ($result['success']) {
                
            } else {
                return \response()->json([
                    'message' => $result['message']
                ], 400);
            }
        }
    }


    public function storeAd()
    {
    }
}