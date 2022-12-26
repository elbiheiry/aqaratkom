<?php

use App\DataTransferObjects\FCMDTO;
use App\Helpers\FCMHelper;
use App\Http\Controllers\DarkModeController;
use App\Notifications\AdIsAcceptedNotification;
use App\Services\MsegatService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Modules\Auction\Entities\Auction;
use Modules\Auth\Entities\User;
use Modules\Estate\Entities\EstateAttribute;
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

    // $auction = Auction::first();
    // $dto = new FCMDTO(
    //     title: __('messages.auction_price_is_updated_title'),
    //     body: __('messages.auction_price_is_updated_body', ['title' => $auction->estate->title, 'price' => 1000000]),
    //     topic: 'auction'
    // );
    // $dto->isHidden()
    //     ->setType('auction')
    //     ->addData('auction', "1e49db4d-3ef3-4f36-ba8a-1b479f73de09")
    //     ->addData('price', 1000000);
    // $ss = FCMHelper::sendTopic($dto);
    // dd($ss);
    // $user = User::first();
    // $user->notify(new AdIsAcceptedNotification("eIB_4rCGQxWgPz3N-y7qlC:APA91bGixv0gNb2Ds3AE0G74jRGmjQLctypNaFBV8Hx0aRAXmi0eD30QkOdPTgvncxTfbyUofK033QgAo-X3UzVtP_tVK0rvnXCqyuuJhdLxIur-HHkQInUGbbkyzU1tdVfJ6ONw4rvv"));
    // dd(FCMHelper::configureClient());
    // DB::table('estate_attribute_values')->upsert(
    //     [
    //         ['value' => 'San Diego12', 'id' => 86, 'estate_attribute_id' => 62],
    //         ['value' => 'New York12', 'id' => 85, 'estate_attribute_id' => 62],
    //         ['value' => 'sam sam', 'estate_attribute_id' => 62, 'id' => 0],
    //         ['value' => 'sam sam', 'estate_attribute_id' => 62, 'id' => 0],
    //         ['value' => 'sam sam', 'estate_attribute_id' => 62, 'id' => 0],
    //     ],
    //     ['id'],
    // );
});