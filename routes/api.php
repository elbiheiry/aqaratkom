<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Modules\Estate\DataTransferObject\EstatableDto;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Entities\Estate;
use Modules\Estate\Services\EstateService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('estate/test', function (Request $request) {
    //first create ad or aucsion
    /* then validate details =>
    *validate attributes is from the same category
    * validate the values is from same attributes (select one)
    * validate the values that is string or number against specific rules

*/
    $request->validate(config('estate.validation_rules'));
    $service = new EstateService();
    $dto = new EstatableDto(Estate::class, 1);
    $request = new EstateDto(
        $request->get('estate'),
        $request->get('details'),
        $request->get('media'),
    );
    return $service->createOrUpdate($request);
});

Route::put("estate/{estate}", function (Request $request, Estate $estate) {
    $request->validate(config('estate.validation_rules'));
    $service = new EstateService();
    $request = new EstateDto(
        $request->get('estate'),
        $request->get('details'),
        $request->get('media'),
    );
    $service->createOrUpdate($request, $estate);
});