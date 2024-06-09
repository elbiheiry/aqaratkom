<?php

namespace Modules\AdLicense\Http\Controllers\Admin;

use App\DataTransferObjects\CoordinateDto;
use App\Services\TakamolatService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Http\Requests\AdFilterRequest;
use Modules\Ad\Http\Requests\AdStoreRequest;
use Modules\Ad\Http\Requests\AdUpdateRequest;
use Modules\Ad\Http\Requests\AdVerifyRequest;
use Modules\Ad\Services\AdDetailsService;
use Modules\Ad\Services\AdService;
use Modules\AdLicense\Entities\AdLicense;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\MediaService;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;

class AdLicenseRequestsController extends Controller
{
    /**
     * filter by status
     * filter by search
     * filter by city
     * page for pending ads
     */
    public function __construct(
        private MediaService $mediaService,
        private AdService $adService,
    ) {
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function completed(AdFilterRequest $request)
    {
        $categories = Category::select(['id', 'name'])->get();
        $cities = City::select(['id', 'name'])->get();
        $ads = $this->adService->getAdminLicenseRequestsAll(true)->paginate(15)->withQueryString();
        return view('adlicense::admin.index', compact('ads', 'categories', 'cities'));
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function pending(AdFilterRequest $request)
    {
        $categories = Category::select(['id', 'name'])->get();
        $cities = City::select(['id', 'name'])->get();
        $ads = $this->adService->getAdminLicenseRequestsAll(false)->paginate(15)->withQueryString();
        return view('adlicense::admin.index', compact('ads', 'categories', 'cities'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function verify(AdLicense $ad)
    {
        $model = $ad;
        return view('adlicense::admin.verify', compact('model'));
    }

    public function show(AdLicense $ad)
    {
        $ad->load($this->adService->getLicenseRelations());
        $ad->details = EstateService::formatDetails($ad->estate);

        $coordinate = new CoordinateDto(
            latName: "estate[lat]",
            longName: "estate[long]",
            lat: $ad->estate->lat,
            long: $ad->estate->long,
        );
        return view('adlicense::admin.show', compact('ad', 'coordinate'));
    }

    public function showInvoice(AdLicense $ad)
    {
        $transaction = Transaction::where('transactionable_id', $ad->id)
            ->where('service_type', PaymentTypeEnum::AdvertisingLicense)
            ->firstOrFail();
        return view('transaction::print', compact('transaction'));
    }

    public function verifyAd(AdVerifyRequest $request, AdLicense $ad)
    {
        // to be used after credentials is added
        $result = TakamolatService::createRequest(
            $request->licenceNumber,
            $request->advertiserId,
            $request->idType == 'marketer' ? 1 : 2
        );
        try {
            DB::beginTransaction();
            if ($result['success']) {
                $ad->update([
                    // 'is_licensed' => 1,
                    'license_number' => $request->licenceNumber,
                ]);
                // $service = new AdDetailsService();
                // $service->updateAdDetails($result['body'], $ad);
                DB::commit();
                return redirect()
                    ->back()
                    ->with('type', 'success')
                    ->with('message', __('messages.success_update'));
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error($th);
            return redirect()->back()->with('error', $result['message']);
        }
    }
}