<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Estate\DataTransferObject\EstateDto;
use Modules\Estate\Services\EstateService;
use Modules\Media\DataTransferObject\MediaDto;
use Modules\Media\Services\LocalMediaService;
use Modules\Media\Services\MediaService;

uses(Tests\TestCase::class);

beforeEach(function () {
    Storage::fake('media');
    $images = [
        UploadedFile::fake()->image('image1.png'),
        UploadedFile::fake()->image('image2.png'),
        UploadedFile::fake()->image('image3.png')
    ];
    $media = [];
    $mediaService = new MediaService(new LocalMediaService());
    foreach ($images as $image) {
        $mediaDto = new MediaDto($image, 'media');
        $media[] = $mediaService->create($mediaDto)->uuid;
    }
    $this->data = [
        "estate" => [
            "city" => 1,
            "category" => 1,
            "neighborhood" => 1,
            "title" => "test",
            "description" => "nsddjh jasdhkjadkahjsjksadha",
            "area" => 1000,
            "age" => 1,
            "is_furniture" => true,
            "bedroom" => 4,
            "lat" => 32.93893,
            "long" => 32.93893
        ],
        "media" => $media,
        'details' => [
            [
                "attribute" => 1,
                "value" => 2
            ],
            [
                "attribute" => 2,
                "value" => 2
            ],
            [
                "attribute" => 3,
                "value" => 1
            ],
            [
                "attribute" => 4,
                "value" => 4
            ]

        ]
    ];
});

test('test_estate_is_created', function () {
    $service = new EstateService();
    $estateDto = new EstateDto(
        $this->data['estate'],
        $this->data['details'],
        $this->data['media'],
    );
    $estate =  $service->createOrUpdate($estateDto);
    $this->assertCount(1, DB::table('estates')->where('id', $estate->id)->get());
})->group('estate');
// test('test_estate_is_updated', function () {
// })->group('estate');
// test('test_estate_media_is_moved', function () {
// })->group('estate');
// test('test_estate_is_building_category_attributes_is_required', function () {
// })->group('estate');
