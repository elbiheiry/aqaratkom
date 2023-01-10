<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\DataTransferObjects\ChangePasswordDTO;
use Modules\Auth\DataTransferObjects\ChangeProfileDTO;
use Modules\Auth\DataTransferObjects\ChangeProfileImageDTO;
use Modules\Auth\Http\Requests\Admin\UpdatePasswordRequest;
use Modules\Auth\Http\Requests\Front\UpdateProfileRequest;
use Modules\Auth\Services\AuthService;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function ads()
    {
        return view('auth::front-end.profile.my-ads');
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
            AuthService::changeProfileImage($changeProfileImageDto);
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
    public function showChangPhoneForm()
    {
        return \view('auth::front-end.profile.change-phone');
    }
}