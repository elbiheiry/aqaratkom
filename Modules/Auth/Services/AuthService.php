<?php

namespace Modules\Auth\Services;

use App\Exceptions\InvalidOtpException;
use Modules\Auth\Entities\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Modules\Auth\Entities\VerificationCode;

class AuthService
{
    /**
     * Register new users.
     *
     * @param  \Requests\Auth\RegisterRequest  $request
     * @return \Illuminate\Http\Response
     */
    public static function register($newUserData)
    {
        $user = User::create($newUserData);
        $user->token = $user->createToken('access token')->plainTextToken;
        return $user;
    }

    /**
     * Authenticate users.
     *
     * @param  Array  $credentials
     * @return Auth\Entities\User|Boolean User instance or false
     */
    public static function login($credentials)
    {
        if (!Auth::attempt($credentials)) {
            throw new AuthenticationException();
        }

        // Revoke old token
        $user = User::where('phone', $credentials['phone'])->first();
        $user->tokens()->where('name', 'access token')->delete();

        static::createToken($user);
        return $user;
    }

    /**
     * Revoke current user access token.
     *
     * @param  \Auth\Entities\User $user
     * @return Boolean
     */
    public static function logout(User $user)
    {
        $user->currentAccessToken()->delete();
        return true;
    }


    public static function createToken(User &$user)
    {
        $user->token = $user->createToken('access token')->plainTextToken;
    }
    /**
     * Generate new otp for user.
     *
     * @param  Array $resetPasswordData
     * @return Boolean
     */
    public static function generateOtp(User $user)
    {
        $verificationCode = VerificationCode::where('user_id', $user->id)->latest()->first();

        if ($verificationCode && now()->isBefore($verificationCode->expire_at)) {
            return $verificationCode;
        }

        return VerificationCode::create([
            'user_id' => $user->id,
            'otp' => rand(123456, 999999),
            'expire_at' => now()->addMinutes(VerificationCode::EXPIRY)
        ]);
    }

    /**
     * Verify user otp.
     *
     * @param  Array $resetPasswordData
     * @return Boolean
     */
    public static function verifyOtp(User $user, $otp)
    {
        $verificationCode = VerificationCode::select(['expire_at', 'id'])
            ->where('user_id', $user->id)
            ->where('otp', $otp)
            ->first();

        if (!isset($verificationCode) || now()->isAfter($verificationCode->expire_at)) {
            throw new InvalidOtpException();
        }

        $verificationCode->update(['expire_at' => now()]);
        $user->phone_verified_at = now();
        $user->save();

        return true;
    }


    /**
     * Reset current user password.
     *
     * @param  Array $resetPasswordData
     * @return Boolean
     */
    public static function resetPassword($resetPasswordData)
    {
        $user = User::where('phone', $resetPasswordData['phone'])->first();
        if (self::verifyOtp($user, $resetPasswordData['otp'])) {
            return $user->forceFill([
                'password' => Hash::make($resetPasswordData['password']),
                'remember_token' => Str::random(60),
            ])->save();
        }
        return false;
    }
}