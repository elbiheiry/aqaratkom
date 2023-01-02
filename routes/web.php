<?php

use App\DataTransferObjects\FCMDTO;
use App\Helpers\FCMHelper;
use App\Http\Controllers\DarkModeController;
use App\Notifications\AdIsAcceptedNotification;
use App\Services\MsegatService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Modules\Auction\Entities\Auction;
use Modules\Auth\Entities\User;
use Modules\Category\Entities\FeaturedCategory;
use Modules\City\Entities\City;
use Modules\Estate\Entities\EstateAttribute;
use Modules\Neighborhood\Entities\Neighborhood;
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
    $cities = City::where('name', '!=', 'الرياض')->get();
    $categories = [];
    foreach ($cities as $city) {
        $categories = [
            ...$categories,
            ['category_id' => 1, 'city_id' => $city->id, 'background' => 'default/categories/1.png', 'type' => 'sell', 'title' => 'فلل للبيع'],
            ['category_id' => 2, 'city_id' => $city->id, 'background' => 'default/categories/2.png', 'type' => 'sell', 'title' => 'شقق للبيع'],
            ['category_id' => 6, 'city_id' => $city->id, 'background' => 'default/categories/3.png', 'type' => 'sell', 'title' => 'استراحات للبيع'],
            ['category_id' => 8, 'city_id' => $city->id, 'background' => 'default/categories/4.png', 'type' => 'sell', 'title' => 'أراضي للبيع'],
        ];
    }

    // 'latlng' => $city->lat . ',' . $city->long

    FeaturedCategory::insert($categories);
});