<?php

namespace Modules\Auth\Services;

use Modules\Auth\Entities\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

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

    $user->token = $user->createToken('access token')->plainTextToken;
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

  /**
   * Reset current user password.
   *
   * @param  Array $resetPasswordData
   * @return Boolean
   */
  public static function resetPassword($resetPasswordData)
  {
    // Here we will attempt to reset the user's password. If it is successful we
    // will update the password on an actual user model and persist it to the
    // database. Otherwise we will parse the error and return the response.
    $status = Password::reset(
      $resetPasswordData,
      function ($user) use($resetPasswordData){
        $user->forceFill([
          'password' => Hash::make($resetPasswordData['password']),
          'remember_token' => Str::random(60),
        ])->save();

        // event(new PasswordReset($user));
      }
    );

    if ($status != Password::PASSWORD_RESET) {
      throw ValidationException::withMessages([
        'email' => [__($status)],
      ]);
    }

    return true;
  }
}
