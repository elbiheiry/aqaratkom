<?php

namespace Modules\Estate\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Modules\Estate\Entities\EstateAttribute;

class EstateDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $data = [
            [
                'name' => 'عدد الصالات',
                'category_id' => 1,
                'type' => 'number',
                // 'values' => [
                //     1, 2, 3, 4, 5, 6, 7, 8
                // ]
            ],
            [
                'name' => 'عدد دورة المياه',
                'category_id' => 1,
                'type' => 'number',
                // 'values' => [
                //     1, 2, 3, 4, 5, 6, 7, 8
                // ]
            ],
            [
                'name' => 'غرفة السائق',
                'category_id' => 1,
                'type' => 'radio',
                'values' => [
                    'نعم', 'لا'
                ]
            ], [
                'name' => 'مطبخ',
                'category_id' => 1,
                'type' => 'radio',
                'values' => [
                    'نعم', 'لا'
                ]
            ],

        ];
        foreach ($data as  $value) {
            $attribute = EstateAttribute::create(
                Arr::only($value, [
                    'name',
                    'category_id',
                    'type',
                ])
            );
            $type = $value['type'];
            if ($type == 'select' || $type == 'radio') {
                $formattedValues = [];
                foreach ($value['values'] as $val) {
                    $formattedValues[] = [
                        'value' => $val,
                        'estate_attribute_id' => $attribute->id,
                        'created_at' => now()->toDateTimeString(),
                        'updated_at' => now()->toDateTimeString(),
                    ];
                }
                $attribute->values()->insert($formattedValues);
            }
        }
        // $this->call("OthersTableSeeder");
    }
}