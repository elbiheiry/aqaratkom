<?php

use App\Http\Controllers\DarkModeController;
use App\Notifications\AdIsAcceptedNotification;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Entities\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('dark-mode-switcher', [DarkModeController::class, 'switch'])->name('dark-mode-switcher');

Route::get('test', function () {
    $user = User::first();
    $user->mobile_token = "ciAjVU5WTFCEIT_Ka6NS1J:APA91bE1kZG8uHeLkJA8XkAZGKrMtri4WPFc9B9AJiu_TRNYwhPA4MUw2Sa1_kZ3AkBak5wYbhhionyqu3GgqbU8xwcHl6ubHdZvovI2iszonh4JceBPj_e0-Fa_ZLxvsTYUVLZp3TDW";
    $user->notify(new AdIsAcceptedNotification($user->mobile_token));
});