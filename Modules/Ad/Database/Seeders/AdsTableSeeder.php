<?php

namespace Modules\Ad\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Category\Entities\Category;
use Modules\City\Entities\City;
use Modules\Estate\Entities\Estate;
use Illuminate\Support\Str;
use Modules\Ad\Entities\Ad;

class AdsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = Category::select(['id'])
            ->with([
                'attributes',
                'attributes.values',
            ])
            ->get();
        $cities = City::select(['id'])->get();
        for ($i = 0; $i < 100; $i++) {
            $category = $categories->random();
            $estate = Estate::create([
                "city_id" => $cities->random()->id,
                "category_id" => $category->id,
                "neighborhood_id" => null,
                "title" => "test",
                "description" => "test aqaratikom",
                "area" => \rand(100, 100000),
                "age" => rand(1, 20),
                'address' => 'Suadi Arabia',
                "is_furniture" => \rand(0, 1),
                "bedroom" => \rand(1, 10),
                "lat" => generate_coordination(18.329384, 30.983334),
                "long" => generate_coordination(38.026428, 46.738586)
            ]);
            $media = $this->generateMedia($estate->id);
            $estate->media()->insert($media);
            $estate->details()->insert($this->generateDetails($estate->id, $category));
            $types = ['rent', 'sell'];
            $statuses = ['pending', 'approved', 'cancelled', 'closed'];
            $status = $statuses[rand(0, 3)];
            Ad::create([
                'uuid' => Str::uuid(),
                'user_id' => 2,
                'estate_id' => $estate->id,
                'type' => $types[rand(0, 1)],
                'status' => $status,
                'views' => $status == 'pending' ? 0 : rand(1, 100),
                'price' => rand(10000, 100000000),
                'is_dependable' => true,
                'accepted_at' => $status == 'pending' ? null : now()->toDateTimeString(),
            ]);
        }
        //each category will have 10 ads  with different statuses
        // $this->call("OthersTableSeeder");
    }
    public function generateMedia(int $estateID)
    {
        return [
            [
                'uuid' => Str::uuid(),
                'url' => 'default/estates/1.png',
                'type' => 'image',
                'storage_location' => 'local',
                'estate_id' => $estateID,
            ],
            [
                'uuid' => Str::uuid(),
                'url' => 'default/estates/2.png',
                'type' => 'image',
                'storage_location' => 'local',
                'estate_id' => $estateID,
            ],
            [
                'uuid' => Str::uuid(),
                'url' => 'default/estates/3.png',
                'type' => 'image',
                'storage_location' => 'local',
                'estate_id' => $estateID,
            ], [
                'uuid' => Str::uuid(),
                'url' => 'default/estates/4.png',
                'type' => 'image',
                'storage_location' => 'local',
                'estate_id' => $estateID,
            ], [
                'uuid' => Str::uuid(),
                'url' => 'default/estates/5.png',
                'type' => 'image',
                'storage_location' => 'local',
                'estate_id' => $estateID,
            ],
            [
                'uuid' => Str::uuid(),
                'url' => 'default/estates/6.png',
                'type' => 'image',
                'storage_location' => 'local',
                'estate_id' => $estateID,
            ],
        ];
    }
    public function generateDetails(int $estateID, Category $category)
    {
        return $category->attributes->map(function ($attribute) use ($estateID) {
            $value = null;
            $type = $attribute->type;
            if ($type == 'select' || $type == 'radio') {
                $value = $attribute->values->random()->id;
            } else if ($type == 'number') {
                $value = rand(1, 10);
            } else {
                $value = 'test';
            }

            $isUserDefinedAttribute = $type == 'number' || $type == 'string';
            $attributeValue = $isUserDefinedAttribute ? [
                'value' => $value,
                'type' => $type,
            ] : [];
            return  [
                'estate_id' => $estateID,
                'estate_attribute_id' => $attribute->id,
                'type' => !$isUserDefinedAttribute ? "select" : "user_value",
                'estate_attribute_value_id' => $isUserDefinedAttribute ? null : $value,
                'value' => \json_encode($attributeValue),
            ];
        })->toArray();
    }
}