<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Entities\User;

class LoginNafathController extends Controller
{
    public function __invoke(Request $request)
    {
        if (is_null($request->user) || is_null($request->token)) {
            return \redirect()->route('login');
        }
        $userID = $request->user;
        $token = $request->token;
        $user = User::query()->where('nationality_id', $userID)->where('one_time_login', $token)->first();
        if (is_null($user)) {
            return \redirect()->route('login');
        }
        $user->update([
            'one_time_login' => null,
        ]);
        Auth::login($user, true);
        return \redirect()->route('front.index');
    }
}
