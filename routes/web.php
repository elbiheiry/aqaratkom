<?php

use App\DataTransferObjects\CoordinateDto;
use App\DataTransferObjects\FCMDTO;
use App\DataTransferObjects\QrcodeDto;
use App\Events\AdminNotification;
use App\Events\VerifyEvent;
use App\Helpers\FCMHelper;
use App\Helpers\Geohash;
use App\Helpers\PermissionGenerator;
use App\Helpers\PriceFormatter;
use App\Http\Controllers\DarkModeController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\LoginNafathController;
use App\Models\Nafath;
use App\Notifications\AdIsAcceptedNotification;
use App\Services\MsegatService;
use App\Services\NafathService;
use App\Services\TakamolatService;
use Faker\Provider\ar_EG\Payment;
use Google\Service\AndroidEnterprise\Permission;
use Google\Service\Calendar\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdType;
use Modules\Ad\Enums\AdNotificationReasonEnum;
use Modules\Ad\Enums\AdNotificationTypeEnum;
use Modules\Ad\Services\AdNotificationService;
use Modules\Ad\Services\AdService;
use Modules\AdLicense\Entities\AdLicense;
use Modules\Auction\Entities\Auction;
use Modules\Auth\Entities\User;
use Modules\BotQuestion\Entities\BotQuestion;
use Modules\Category\Entities\FeaturedCategory;
use Modules\City\Entities\City;
use Modules\Estate\Entities\Estate;
use Modules\Estate\Entities\EstateAttribute;
use Modules\Estate\Entities\EstateMedia;
use Modules\Neighborhood\Entities\Neighborhood;
use Modules\SEO\Entities\SEO;
use Modules\SEO\Services\SeoService;
use Modules\Setting\Entities\Settings;
use Modules\Setting\Services\SettingsService;
use Modules\Subscription\Entities\SubscriptionFeature;
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentService;
use Modules\Users\Entities\OwnerProfile;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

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
Route::view('map', 'front-end.map');
Route::get('/.well-known/assetlinks.json', function () {
    return [[
        "relation" => ["delegate_permission/common.handle_all_urls"],
        "target" => [
            "namespace" => "android_app",
            "package_name" => "com.fivegfordesign.aqaratikom",
            "sha256_cert_fingerprints" => ["F3:E6:5E:EB:88:68:1B:77:B4:28:CD:2C:A9:4B:9A:F4:AD:81:A9:12:6C:3B:C3:BD:7D:27:51:F3:51:AD:2D:40"]
        ]
    ]];
});
Route::get('/.well-known/apple-app-site-association', function () {
    return [
        "applinks" => [
            "apps" => [],
            "details" => [
                [
                    "appID" => "CAD8L7SA8G.com.fivegfordesign.aqaratikom",
                    "paths" => [
                        "*"
                    ]
                ]
            ]
        ]
    ];
});

Route::get('/', [FrontEndController::class, 'home'])->name('front.index');
Route::get('/page/{page}', [FrontEndController::class, 'policy'])->name('front.policy');
Route::view('landing-social', 'social');

Route::view('delete-user', 'front-end.delete-user')->name('delete-user.show');
Route::get('suggestions', [FrontEndController::class, 'showSuggestionsForm'])->name('suggestions.show');
Route::post('suggestions', [FrontEndController::class, 'storeSuggestions'])->name('suggestions.store');


Route::get('payment', function () {
    if (request()->has('status') && request()->get('status'))
        return view('front-end.success-payment');
    else
        return view('front-end.failed-payment');
})->name('payment');





Route::view('forwarder', 'front-end.forwarder');

// Route::get('/add-new-settings', function () {
//     Settings::insert([
//         [
//             'key' => 'snapchat',
//             'value' => 'https://t.snapchat.com/ErHGzbOw',
//             'group' => 'contact-us',
//         ], [
//             'key' => 'tiktok',
//             'value' => 'https://t.snapchat.com/ErHGzbOw',
//             'group' => 'contact-us',
//         ],
//     ]);
// });

Route::get('/generate-permissions', function () {
    PermissionGenerator::generate();
});

Route::get('rand-pass', function () {
    dd(bcrypt('12345678'));
});

Route::get('/v1/test-facebook', function () {
    request()->validate(['code' => 'required|string|min:3|max:500']);
    $user = Socialite::driver('facebook')->user();
    Log::info(json_encode($user));
    Log::info('code: ' . request()->get('code'));
    return response()->json($user);
});
