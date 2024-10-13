<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToProvider($provider)
    {
        \abort_if(!\in_array($provider, config('services.allowed_social_login')), Response::HTTP_NOT_FOUND);
        return Socialite::driver($provider)->redirect();
    }

    public function handleCallback($provider)
    {
        $user = Socialite::driver($provider)->user();
        $token = $this->findOrCreateUser($user, $provider);

        return redirect(url(config('services.front_redirect_link') . '?token=' . $token));
    }
    public function findOrCreateUser($user, $provider)
    {
        $authUser = User::where('email', $user->email)->first();
        //check on the provider created by
        if (!$authUser) {

            $name = explode(' ', $user->name);
            $formattedName = \array_map(function ($str) {
                return \strtolower($str);
            }, $name);
            $authUser = User::create([
                'username' => implode('', $formattedName),
                'uuid' => Str::ulid(),
                'first_name' => $name[0],
                'family_name' => $name[1],
                'email' => $user->email,
                'email_verified_at' => \Carbon\Carbon::now(),
                'password' => Hash::make($user->getName() . '@' . $user->getId())
            ]);
        }
        SocialLogin::query()->updateOrCreate([
            'user_id' => $authUser->id,
            'provider' => $provider,
        ], [
            'provider_token' => $user->getId(),
        ]);
        return $authUser->createToken('loginToken')->plainTextToken;
    }
}
