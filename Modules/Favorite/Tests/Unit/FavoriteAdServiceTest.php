<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Favorite\Services\FavoriteAdService;
use Illuminate\Support\Str;
use Modules\Ad\Entities\Ad;
use Modules\Favorite\Entities\Favorite;
use Modules\Favorite\Services\FavoriteService;

uses(Tests\TestCase::class);

test('test_service_will_throw_exception_with_wrong_id', function () {
    $this->expectException(ModelNotFoundException::class);
    $service = new FavoriteAdService();
    $service->validate(Str::uuid());
})->throws(ModelNotFoundException::class)
    ->group('favorite');
test('test_service_will_not_throw_exception_with_wrong_id', function () {
    $service = new FavoriteAdService();
    $ad = Ad::first();
    $id = $service->validate($ad->uuid);
    $this->assertEquals($ad->id, $id);
})
    ->group('favorite');
test('test_service_add_ad_to_favorite', function () {
    // $this->acting
    $service = new FavoriteService(new FavoriteAdService);
    $ad = Ad::first();
    $service->toggle($ad->uuid);
    $this->assertEquals($ad->id, Favorite::select());
})
    ->group('favorite');