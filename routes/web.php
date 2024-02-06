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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdType;
use Modules\Ad\Services\AdService;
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
use Modules\Transaction\DTO\PaymentDTO;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Enums\PaymentTypeEnum;
use Modules\Transaction\Services\PaymentService;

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
            "sha256_cert_fingerprints" => ["F6:46:45:5D:BD:D0:67:CA:D9:8D:ED:CF:50:92:52:31:A6:B2:7C:13:6E:B5:26:01:EF:07:14:D6:3D:A8:AD:CE"]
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
                        "/*"
                    ]
                ]
            ]
        ]
    ];
});

Route::get('/', [FrontEndController::class, 'home'])->name('front.index');
Route::get('/page/{page}', [FrontEndController::class, 'policy'])->name('front.policy');
Route::view('landing-social', 'social');

Route::get('update-marketers', function () {
    $marketers = User::role('marketer')->get();
    foreach ($marketers as $marketer) {
        $marketer->marketerProfile()->update([
            'qr_code' => create_qr_code(
                new QrcodeDto(
                    route('front.marketer.show', ['marketer' => $marketer->uuid]),
                    'marketers'
                )
            )
        ]);
    }
});

Route::view('delete-user', 'front-end.delete-user')->name('delete-user.show');
Route::get('suggestions', [FrontEndController::class, 'showSuggestionsForm'])->name('suggestions.show');
Route::post('suggestions', [FrontEndController::class, 'storeSuggestions'])->name('suggestions.store');


Route::get('payment', function () {
    return '';
})->name('payment');

Route::any('nafath-callback', function () {

    if (is_null(request()->get('requestId')) || is_null(request()->get('transId')))
        return;
    NafathService::checkStatus(request()->get('requestId'), request()->get('transId'));
});


Route::get('login-nafath', LoginNafathController::class)->name('nafath-login');



Route::get('add-geohash', function () {
    $estates = Estate::select(['id', 'lat', 'long'])->get();
    foreach ($estates as $estate) {
        $estate->update([
            'geo_hash' => Geohash::encode($estate->lat, $estate->long, 12),
        ]);
    }
});
Route::get('/upload-files', function () {
    $estates = Estate::select(['id'])->with(['media'])->latest()->limit(10)->get();
    foreach ($estates as $estate) {
        $estate->media->each(function ($media) {

            $media->update([
                'new_url' => Storage::disk('s3')->putFile('estates', new \Illuminate\Http\File(public_path($media->url)))
            ]);
            dump(Storage::disk("s3")->url($media->new_url));
        });
    }
});
Route::get('test-geohash', function () {
    // dd(getDistanceBetweenPoints(20.7518340095346, 44.26666159182787, 28.670507837572757, 49.21051025390624));
    // dd(Geohash::encode(24.71117092355368, 46.73858592286706, 12));
    // dd(Geohash::decode('t4'));
    $service = new AdService();
    /**
     * {
"city": 58,
"sort": 0,
"second_point": {
"lat": 20.7518340095346,
"long": 44.26666159182787
},
"center": {
"lat": 24.71117092355368,
"long": 46.73858592286706
},
"north_point": {
"lat": 28.670507837572757,
"long": 49.21051025390624
}
}
     */
    $coordinate = new CoordinateDto(
        lat: 24.71117092355368,
        long: 46.73858592286706,
    );
    $secondCoordinate = new CoordinateDto(
        lat: 28.670507837572757,
        long: 49.21051025390624,
    );
    dd($service->getAdsByGeoHash($coordinate, $secondCoordinate));
});
