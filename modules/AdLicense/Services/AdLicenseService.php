<?php

namespace Modules\AdLicense\Services;

use App\Events\AdminNotification;
use Exception;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Actions\CreateAdLicense;
use Modules\Ad\DataTransferObject\AdDto;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Services\AdService;
use Modules\Ad\Traits\BaseUserAdQuery;
use Modules\AdLicense\Entities\AdLicense;
use Modules\Coupon\Entities\Coupon;
use Modules\Coupon\Services\CouponService;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Setting\Services\SettingsService;
use Modules\Subscription\Services\Features\IncrementFeatureUsageHandler;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Transaction\DTO\PaymentAmountDTO;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentService;
use Modules\Transaction\Services\TransactionsService;

class AdLicenseService
{
    use BaseUserAdQuery;
    public function createOrUpdate(AdDto $adDto, EstateDto $estateDto, ?AdLicense $ad = null): ?AdLicense
    {
        $ad =  DB::transaction(function () use (&$ad, $estateDto, $adDto) {
            $estateService = new EstateService();
            if (is_null($ad)) {
                $license = (new CreateAdLicense)->handle($adDto, $estateDto);
                event(new AdminNotification(__('messages.new_license_request_is_added', ['name' => $adDto->getOwner()->name])));
                return $license;
            } else {
                $estate = $estateService->createOrUpdate($estateDto, $ad->estate);
                $adDto->setEstateID($estate->id);
                $ad->update([
                    ...$adDto->toArray(),
                    // 'status' => 'pending',
                    // 'accepted_at' => null,
                ]);
                return $ad;
            }
        });
        $ad->load((new AdService)->getLicenseRelations());
        return $ad;
    }
    public function getUserLicense(int $userID, string $status)
    {
        return
            $this->baseUserAdLicenseQuery()
            // ->normalAd()
            ->owner($userID)
            ->licenseStatus($status)
            ->orderByDesc('ad_licenses.id')->paginate(15);
    }
    public function getCompanyBranchLicense(int $companyBranchID, string $status)
    {
        return
            $this->baseUserAdLicenseQuery()
            ->join('company_branch_ad_licenses', 'company_branch_ad_licenses.ad_id', '=', 'ads.id')
            ->where('company_branch_ad_licenses.company_branch_id', $companyBranchID)
            ->licenseStatus($status)

            ->orderByDesc('ad_licenses.id')->paginate(15);
    }
    public function isAdLicenseOwner(AdLicense $ad)
    {
        \abort_if($ad->user_id != auth()->id(), 404);
    }
    public function payFees(AdLicense $ad)
    {
        $this->isAdLicenseOwner($ad);
        \abort_if($ad->status->value != 'pending', 404);

        request()->validate([
            'payment_method' => 'required|numeric',
            'coupon' => 'nullable|string|min:3|max:255',
        ]);
        $paymentService = new PaymentService();
        $userType = auth()->user()->type;
        $licensePriceKey = match ($userType) {
            'owner' => 'ad-license-price',
            'marketer' => 'ad-license-marketer-price',
            'company' => 'ad-license-company-price',
        };
        $price = floatval(SettingsService::getSingle('ad_license', $licensePriceKey)['value']);
        if (request()->has('coupon')) {
            $coupon = Coupon::where('code', request()->coupon)->where('usage', 'services')->first();
            CouponService::validate($coupon);
        }
        $ad->update([
            'license_cost' => $price,
        ]);
        $amountDto = new PaymentAmountDTO($price, request()->get('coupon'));
        $paymentDto = new PaymentDTO(
            auth()->user()->name,
            auth()->user()->phone,
            auth()->user()->email,
            PaymentTypeEnum::AdvertisingLicense,
            request()->payment_method,
            $ad,
            $amountDto,
        );
        return $paymentService->createLink($paymentDto);
    }
    public function payInvoice(AdLicense $ad)
    {
        $transaction = $ad->licenseInvoice;
        abort_if(is_null($transaction), 404);
        $transactionService = new TransactionsService();
        return $transactionService->pay($transaction->uuid);
    }
}