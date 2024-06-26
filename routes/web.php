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

// Route::get('update-marketers', function () {
//     $marketers = User::role('marketer')->get();
//     foreach ($marketers as $marketer) {
//         $marketer->marketerProfile()->update([
//             'qr_code' => create_qr_code(
//                 new QrcodeDto(
//                     route('front.marketer.show', ['marketer' => $marketer->uuid]),
//                     'marketers'
//                 )
//             )
//         ]);
//     }
// });

Route::view('delete-user', 'front-end.delete-user')->name('delete-user.show');
Route::get('suggestions', [FrontEndController::class, 'showSuggestionsForm'])->name('suggestions.show');
Route::post('suggestions', [FrontEndController::class, 'storeSuggestions'])->name('suggestions.store');


Route::get('payment', function () {
    if (request()->has('status') && request()->get('status'))
        return view('front-end.success-payment');
    else
        return view('front-end.failed-payment');
})->name('payment');

Route::any('nafath-callback', function () {

    if (is_null(request()->get('requestId')) || is_null(request()->get('transId')))

        return;
    NafathService::checkStatus(request()->get('requestId'), request()->get('transId'));
});


Route::get('login-nafath', LoginNafathController::class)->name('nafath-login');



// Route::get('add-geohash', function () {
//     $estates = Estate::select(['id', 'lat', 'long'])->get();
//     foreach ($estates as $estate) {
//         $estate->update([
//             'geo_hash' => Geohash::encode($estate->lat, $estate->long, 12),
//         ]);
//     }
// });

// Route::get('add-new-role', function () {
//     Role::create(['name' => 'company_branch']);
// });
// Route::get('change-new-url', function () {
//     $medias = EstateMedia::query()->where('new_url', '!=', null)->get();
//     foreach ($medias as $media) {
//         $media->update([
//             'new_url' => config('filesystems.disks.s3.url') . '/' . $media->new_url
//         ]);
//     }
// });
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
// Route::get('generate-owners-profile', function () {
//     User::role('owner')->get()->each(function (User $owner) {
//         OwnerProfile::create([
//             'whatsapp_number' => $owner->phone,
//             'qr_code' => \create_qr_code(new QrcodeDto(
//                 route('front.owner.show', ['owner' => $owner->uuid]),
//                 'owners'
//             )),
//             'user_id' => $owner->id
//         ]);
//         $owner->syncRoles('owner');
//     });
// });


// Route::get('private-add-subscription', function () {
//     try {
//         DB::beginTransaction();
//         $user = User::find(request('user_id'));
//         $package = \Modules\Package\Entities\Package::find(request('package_id'));
//         $subscription = $user->subscriptions()->create([
//             'package_id' => $package->id,
//             'package_name' => $package->title,
//             'user_name' => $user->name,
//             'user_phone' => $user->phone,
//             'status' => 'approved',
//             'start_at' => now(),
//             'end_at' => now()->addMonths($package->months),
//         ]);
//         $data = [];
//         foreach ($package->features as $feature) {
//             $data[] = [
//                 'subscription_id' => $subscription->id,
//                 'feature_title' => $feature->title,
//                 'feature_type' => $feature->type,
//                 'feature_value' => json_encode($feature->value),
//                 'package_feature_id' => $feature->id,
//                 'start_count' => $feature->value['count'],
//                 'remaining_count' => $feature->value['count'],
//             ];
//         }
//         SubscriptionFeature::insert($data);
//         DB::commit();
//     } catch (\Throwable $th) {
//         //throw $th;
//         DB::rollBack();
//         dd($th);
//     }
// });

// Route::get('/add-sub-accounts', function () {
//     try {
//         DB::beginTransaction();
//         User::query()
//             ->select(['id'])
//             ->whereIn('email', [
//                 '830Roya@mail.com',
//                 '380Roya@gmail.com',
//                 '924Roya@gmail.com',
//                 '450Roya@gmail.com',
//                 '240Roya@gmail.com',
//                 '337Roya@gmail.com',
//                 '337Roya@gmail.com',
//                 '472Roya@gmail.com',
//                 '235Roya@gmail.com',
//                 '730Roya@gmail.com',
//                 '783Roya@gmail.com',
//                 '781Roya@gmail.com',
//             ])->orWhereIn('phone', [
//                 '+966558307755',
//                 '+966553807755',
//                 '+966559247755',
//                 '+966554507755',
//                 '+966552407755',
//                 '+966503375566',
//                 '+966533375588',
//                 '+966554727755',
//                 '+966552357755',
//                 '+966557307755',
//                 '+966557837755',
//                 '+966557817755',
//             ])->update([
//                 'main_account_id' => '764',
//                 'type' => 'company_branch'
//             ]);
//         $userIDs = User::query()
//             ->select(['id'])
//             ->whereIn('email', [
//                 '830Roya@mail.com',
//                 '380Roya@gmail.com',
//                 '924Roya@gmail.com',
//                 '450Roya@gmail.com',
//                 '240Roya@gmail.com',
//                 '337Roya@gmail.com',
//                 '337Roya@gmail.com',
//                 '472Roya@gmail.com',
//                 '235Roya@gmail.com',
//                 '730Roya@gmail.com',
//                 '783Roya@gmail.com',
//                 '781Roya@gmail.com',
//             ])->orWhereIn('phone', [
//                 '+966558307755',
//                 '+966553807755',
//                 '+966559247755',
//                 '+966554507755',
//                 '+966552407755',
//                 '+966503375566',
//                 '+966533375588',
//                 '+966554727755',
//                 '+966552357755',
//                 '+966557307755',
//                 '+966557837755',
//                 '+966557817755',
//             ])->get();
//         $mainAccount = User::find('764');
//         $ads = Ad::query()->select(['id', 'user_id'])->whereIn('user_id', $userIDs)->get();
//         foreach ($ads as $ad) {

//             DB::table('company_branch_ads')->insert([
//                 'company_branch_id' => $ad->user_id,
//                 'ad_id' => $ad->id
//             ]);
//             $ad->update([
//                 'user_id' => '764',
//                 'owner_name' => $mainAccount->name,
//             ]);
//         }
//         DB::commit();
//     } catch (\Throwable $th) {
//         DB::rollBack();
//         dd($th);
//     }
// });
// Route::get('insert-estate-request-setting', function () {
//     Settings::insert([
//         [
//             'key' => 'estate_request_price',
//             'value' => '35',
//             'group' => 'estate_request',
//         ],
//     ]);
// });
// Route::get('insert-invoice-setting', function () {
//     Settings::insert([
//         [
//             'key' => 'tax_number',
//             'value' => '000',
//             'group' => 'invoice_settings',
//         ],
//     ]);
//     Artisan::call('cache:clear');
// });
Route::get('rand-pass', function () {
    dd(bcrypt('12345678'));
});

Route::get('test-notification', function () {
    $service = new AdNotificationService();
    $takamolatService = new TakamolatService();
    $result = $takamolatService->createRequest(
        "7200201702",
        "7028389067",
        2
    );
    $ad = Ad::with(['estate'])->where('license_number', '7200201702')->first();
    $data = $service->formatDetails(
        $result['body'],
        $ad->shareLink,
        $ad->estate->qr_code,
        AdNotificationTypeEnum::DisplayAd,
        AdNotificationReasonEnum::Other,
    );

    dump($data);
    dd($service->sendNotification($data));
});

Route::get('/add-license-requests', function () {
    try {
        DB::beginTransaction();
        $relations = (new AdService)->getRelations();
        Ad::query()->where('is_license_request', 1)
            ->with($relations)
            ->chunk(10, function ($ads) {
                foreach ($ads as $ad) {
                    $license = AdLicense::create(
                        $ad->toArray()
                    );
                    $companyBranchID = DB::table('company_branch_ads')->where('ad_id', $ad->id)->first();
                    if ($companyBranchID) {
                        DB::table('company_branch_ad_licenses')->insert([
                            'company_branch_id' => $companyBranchID->company_branch_id,
                            'ad_license_id' => $license->id
                        ]);
                    }
                    $estateData = array_merge($ad->estate->toArray(), [
                        'type' => 'ad_license'
                    ]);
                    $estate = Estate::create($estateData);
                    foreach ($ad->estate->media as $media) {
                        EstateMedia::create(array_merge($media->toArray(), [
                            'estate_id' => $estate->id,
                            'uuid' => Str::uuid(),
                        ]));
                    }
                }
            });
        DB::commit();
    } catch (\Throwable $th) {
        DB::rollBack();
        dd($th);
    }
});