<?php

use App\Http\Controllers\DarkModeController;
use App\Notifications\AdIsAcceptedNotification;
use App\Services\MsegatService;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Entities\User;
use Modules\Setting\Services\SettingsService;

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
});
