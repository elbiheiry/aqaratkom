<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\SocialLoginRequest;
use Modules\Auth\Transformers\AuthUserResource;
use Modules\Users\Entities\SocialLogin;

class SocialAuthController extends Controller
{
    public function login(SocialLoginRequest $request)
    {
        return new AuthUserResource($this->findOrCreateUser($request->validated()));
    }
    public function findOrCreateUser(array $data)
    {
        $authUser = User::query()
            ->when(isset($data['email']) && !\is_null($data['email']), function ($query) use ($data) {
                return $query->where('email', $data['email']);
            })
            ->when(isset($data['phone']) && !\is_null($data['phone']), function ($query) use ($data) {
                return $query->where('phone', $data['phone']);
            })->first();
        //check on the provider created by
        if (!$authUser) {
            $authUser = User::create(\array_merge($data, [
                'type' => 'customer',
                'uuid' => \Str::ulid(),
                'email_verified_at' => \Carbon\Carbon::now(),
                'password' => Hash::make(\Str::random(8)),
                'profile' => 'default/profile.png'
            ]));
        } else
            $authUser->update(['mobile_token' => $data['mobile_token']]);
        SocialLogin::query()->updateOrCreate([
            'user_id' => $authUser->id,
            'provider' => $data['provider'],
        ], [
            'provider_token' => $data['token'],
        ]);
        return $authUser;
    }
}
