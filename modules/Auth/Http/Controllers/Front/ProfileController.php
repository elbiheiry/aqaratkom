<?php

namespace Modules\Auth\Http\Controllers\Front;

use App\Helpers\FavoriteTrait;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\Ad\Entities\Ad;
use Modules\Auth\DataTransferObjects\ChangePasswordDTO;
use Modules\Auth\DataTransferObjects\ChangeProfileDTO;
use Modules\Auth\DataTransferObjects\ChangeProfileImageDTO;
use Modules\Auth\DataTransferObjects\CreateCompanyBranchDTO;
use Modules\Auth\DataTransferObjects\MainAccountCompanyDTO;
use Modules\Auth\DataTransferObjects\UpdateCompanyBranchDTO;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Admin\UpdatePasswordRequest;
use Modules\Auth\Http\Requests\Api\ChangePhoneRequest;
use Modules\Auth\Http\Requests\Api\VerifyNewPhoneRequest;
use Modules\Auth\Http\Requests\Front\UpdateCompanyProfileRequest;
use Modules\Auth\Http\Requests\Front\UpdateProfileRequest;
use Modules\Auth\Http\Requests\Front\StoreCompanyBranchRequest;
use Modules\Auth\Http\Requests\Front\UpdateCompanyBranchRequest;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Services\CompanyBranchesService;
use Modules\City\Entities\City;
use Modules\Package\Entities\AdFeaturePackage;
use Modules\Subscription\Services\SubscriptionService;
use Illuminate\Support\Str;
use Modules\Auth\DataTransferObjects\UpdateCompanyBranchFrontDTO;
use Modules\Setting\Services\SettingsService;
use Modules\Transaction\Services\TransactionsService;
use Modules\Transaction\Transformers\TransactionResource;

class ProfileController extends Controller
{
    use FavoriteTrait;
    public function __construct(private CompanyBranchesService $service, private TransactionsService $transactionsService)
    {
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function ads()
    {
        $packages = AdFeaturePackage::query()->where('type', auth()->user()->type)->get();
        return view('auth::front-end.profile.my-ads', compact('packages'));
    }
    public function marketRequest()
    {
        return view('auth::front-end.profile.market-requests');
    }
    public function licenceRequest()
    {
        $packages = AdFeaturePackage::query()->where('type', auth()->user()->type)->get();
        return view('auth::front-end.profile.licence-requests', compact('packages'));
    }
    public function licenceRequestState(Ad $ad)
    {
        return view('auth::front-end.profile.licence-request-state', ['ad' => $ad]);
    }
    public function bids()
    {
        return view('auth::front-end.profile.my-bids');
    }
    public function subAccounts()
    {
        return view('auth::front-end.profile.sub-accounts');
    }

    public function transactions()
    {
        return view('auth::front-end.profile.transactions');
    }

    public function prepaid_transactions()
    {
        return view('auth::front-end.profile.prepaid_transactions');
    }

    public function showChangeDataForm()
    {
        return \view('auth::front-end.profile.change-data');
    }
    public function updateProfile(UpdateProfileRequest $request)
    {
        $changeDto = new ChangeProfileDTO($request->get('name'), $request->get('email'));
        AuthService::changeProfile($changeDto);
        if ($request->has('image')) {
            $changeProfileImageDto = new ChangeProfileImageDTO($request->file('image'), auth()->user()->profile);
            AuthService::changeProfileImage($changeProfileImageDto, auth()->user());
        }
        if (auth()->user()->type == 'marketer') {
            $marketer = auth()->user()->marketerProfile;
            $marketer->update($request->except(['_token', 'image']));
        }
        return \redirect_response('success', __('messages.success_update'), 'front.change-data.show');
    }
    public function showChangePasswordForm()
    {
        return \view('auth::front-end.profile.change-password');
    }
    public function updatePassword(UpdatePasswordRequest $request)
    {
        $changePasswordDto = new ChangePasswordDTO(
            $request->get('old_password'),
            $request->get('password'),
            auth()->user()->password,
        );
        AuthService::changePassword($changePasswordDto);
        return \redirect_response('success', __('messages.success_update'), 'front.change-password.show');
    }
    public function showChangePhoneForm()
    {
        return \view('auth::front-end.profile.change-phone');
    }
    public function changePhone(ChangePhoneRequest $request)
    {
        $phone = $request->phone;
        $code = (string)AuthService::changePhoneNumber($phone)->code;
        session()->put('phone', $phone);
        session()->put('code', $code);
        return redirect()->to(route('front.verify-phone.show'));
    }
    public function showVerifyPhoneForm()
    {
        $code = session()->get('code');
        $phone = session()->get('phone');
        return view('auth::front-end.verify', compact('code', 'phone'));
    }
    public function verifyPhone(VerifyNewPhoneRequest $request)
    {
        AuthService::verifyNewNumber($request->phone, $request->code);
        return redirect()->to(route('front.index'));
    }
    public function favorites()
    {
        $ads = auth()->user()->favoriteAds()->get();
        foreach ($ads as $ad) {
            $ad->is_favorite = $this->addIsFavorite($ad->id, Ad::class);
        }

        return view('auth::front-end.profile.favorite', ['ads' => $ads]);
    }
    public function showCompanyProfileForm()
    {
        $cities = City::select(['id', 'name'])->get();
        $company = auth()->user()->companyProfile;
        return view('auth::front-end.profile.company-profile', compact('company', 'cities'));
    }
    public function updateCompanyProfile(UpdateCompanyProfileRequest $request)
    {
        $request->merge(['whatsapp_number' => $request->get('whatsapp')]);
        auth()->user()->companyProfile()->update($request->except(['_token', 'whatsapp']));
        return redirect()->route('front.company-profile.show');
    }

    public function createSubAccount()
    {
        return view('auth::front-end.profile.sub-accounts-create');
    }

    public function editSubAccount(User $user)
    {
        return view('auth::front-end.profile.sub-accounts-edit', ['user' => $user]);
    }

    public function storeSubAccount(StoreCompanyBranchRequest $request)
    {

        abort_if(auth()->user()->type != 'company', Response::HTTP_BAD_REQUEST);
        abort_if(!auth()->user()->is_authorized, Response::HTTP_BAD_REQUEST, __('messages.you_are_not_authorized'));

        SubscriptionService::checkHasActiveSubscription();
        $companyDto = new MainAccountCompanyDTO(
            auth()->user()->email,
            auth()->id(),
            auth()->user()->nationality_id
        );
        $this->service->create(CreateCompanyBranchDTO::fromRequest($request, $companyDto));

        session()->flash('success', 'تم إضافة الفرع بنجاح');
        return redirect()->route('front.profile.subAccounts');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function updateSubAccount(UpdateCompanyBranchRequest $request, User $branch)
    {
        $this->service->updateFront(UpdateCompanyBranchFrontDTO::fromRequest($request, $branch));

        session()->flash('success', 'تم تعديل بيانات الفرع بنجاح');
        return redirect()->route('front.profile.subAccounts');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroySubAccount(User $user)
    {
        $user->delete();

        session()->flash('success', 'تم حذف بيانات الفرع بنجاح');
        return redirect()->back();
    }
}
