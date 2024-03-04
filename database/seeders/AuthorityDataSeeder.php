<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\AdSettings\Entities\Age;
use Modules\AdSettings\Entities\Channels;
use Modules\AdSettings\Entities\PropertyFace;
use Modules\AdSettings\Entities\PropertyInstrumentPaper;
use Modules\AdSettings\Entities\PropertyUsages;
use Modules\AdSettings\Entities\PropertyUtility;
use Modules\AdSettings\Entities\Region;
use Modules\Category\Entities\Category;

class AuthorityDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        PropertyInstrumentPaper::insert([
            [
                'authority_id' => 1,
                'name' => 'صك إلكتروني'
            ],
            [
                'authority_id' => 2,
                'name' => 'صك السجل العقاري'
            ],
            [
                'authority_id' => 3,
                'name' => 'صك ورقي'
            ],
            [
                'authority_id' => 4,
                'name' => 'حجة استحكام'
            ],
            [
                'authority_id' => 5,
                'name' => 'صك عقار مع حصر ورثة'
            ],
            [
                'authority_id' => 6,
                'name' => 'عقد ايجار الكتروني'
            ],
            [
                'authority_id' => 7,
                'name' => 'حالة تعاقدية في منصة ايجار'
            ],
            [
                'authority_id' => 8,
                'name' => 'صك تمويلي'
            ],
            [
                'authority_id' => 9,
                'name' => 'صك عقار مع عقد بيع'
            ],
            [
                'authority_id' => 10,
                'name' => 'صك عقار مع شهادة وقفية'
            ],
            [
                'authority_id' => 11,
                'name' => 'صك عقار مع إسناد عقار'
            ],
            [
                'authority_id' => 12,
                'name' => 'وثيقة ملكية المنفعة'
            ],
            [
                'authority_id' => 13,
                'name' => 'صك عقار مع صك ولاية'
            ],
            [
                'authority_id' => 14,
                'name' => 'صك عقار مع أمر قضائي'
            ],
            [
                'authority_id' => 15,
                'name' => 'عقد وافي'
            ],
            [
                'authority_id' => 16,
                'name' => 'صك عقار مع قرار وزاري'
            ],
        ]);

        PropertyUtility::insert([
            [
                'authority_id' => 1,
                'name' => 'كهرباء'
            ],
            [
                'authority_id' => 2,
                'name' => 'مياه'
            ],
            [
                'authority_id' => 3,
                'name' => 'صرف صحي'
            ],
            [
                'authority_id' => 4,
                'name' => 'لا يوجد خدمات'
            ],
            [
                'authority_id' => 5,
                'name' => 'هاتف'
            ],
            [
                'authority_id' => 6,
                'name' => 'الياف ضوئية'
            ],
            [
                'authority_id' => 7,
                'name' => 'تصريف الفيضانات'
            ]
        ]);
        PropertyUsages::insert([
            ['authority_id' => 1, 'name' =>    'زراعي '],
            ['authority_id' => 2, 'name' =>    'سكني '],
            ['authority_id' => 3, 'name' =>    'تجاري'],
            ['authority_id' => 4, 'name' =>    'صناعي'],
            ['authority_id' => 5, 'name' =>    'صحي '],
            ['authority_id' => 6, 'name' =>    'تعليمي ']
        ]);
        Channels::insert([
            ['authority_id' => 1, 'name' =>    'منصة مرخصة '],
            ['authority_id' => 2, 'name' =>    'لوحة إعلانية '],
            ['authority_id' => 3, 'name' =>    'منصات التواصل الإجتماعي'],
            ['authority_id' => 4, 'name' =>    'الإذاعة'],
            ['authority_id' => 5, 'name' =>    'أخرى']
        ]);
        PropertyFace::insert([
            ['authority_id' => 1, 'name' =>    'شرقية'],
            ['authority_id' => 2, 'name' =>    'غربية'],
            ['authority_id' => 3, 'name' =>    'شمالية'],
            ['authority_id' => 4, 'name' =>    'جنوبية'],
            ['authority_id' => 5, 'name' =>    'شمالية شرقية'],
            ['authority_id' => 6, 'name' =>    'جنوبية شرقية'],
            ['authority_id' => 7, 'name' =>    'جنوبية غربية'],
            ['authority_id' => 8, 'name' =>    'شمالية غربية'],
            ['authority_id' => 9, 'name' =>    'ثلاثة شوارع'],
            ['authority_id' => 10, 'name' =>    'اربعة شوارع']
        ]);

        Age::insert([
            ['authority_id' => 1, 'name' =>    'جديد'],
            ['authority_id' => 2, 'name' =>    'اقل من سنة'],
            ['authority_id' => 3, 'name' =>    'سنة'],
            ['authority_id' => 4, 'name' =>    'سنتين'],
            ['authority_id' => 5, 'name' =>    'ثلاث سنوات'],
            ['authority_id' => 6, 'name' =>    'اربع سنوات'],
            ['authority_id' => 7, 'name' =>    'خمس سنوات'],
            ['authority_id' => 8, 'name' =>    'ست سنوات'],
            ['authority_id' => 9, 'name' =>    'سبع سنوات'],
            ['authority_id' => 10, 'name' =>    'ثمان سنوات'],
            ['authority_id' => 11, 'name' =>    'تسع سنوات'],
            ['authority_id' => 12, 'name' =>    'عشر سنوات'],
            ['authority_id' => 13, 'name' =>    'اكثر من عشر سنوات']
        ]);
        $data = [
            ['authority_id' => 1, 'name' => 'أرض'],
            ['authority_id' => 2, 'name' => 'دور'],
            ['authority_id' => 3, 'name' => 'شقة'],
            ['authority_id' => 4, 'name' => 'فيلا'],
            ['authority_id' => 5, 'name' => 'شقَّة صغيرة (استوديو)'],
            ['authority_id' => 6, 'name' => 'غرفة'],
            ['authority_id' => 7, 'name' => 'استراحة'],
            ['authority_id' => 8, 'name' => 'مجمع'],
            ['authority_id' => 9, 'name' => 'برج'],
            ['authority_id' => 10,    'name' => 'معرض'],
            ['authority_id' => 11,    'name' => 'مكتب'],
            ['authority_id' => 12,    'name' => 'مستودع'],
            ['authority_id' => 13,    'name' => 'كشك'],
            ['authority_id' => 14,    'name' => 'سينما'],
            ['authority_id' => 15,    'name' => 'فندق'],
            ['authority_id' => 16,    'name' => 'مواقف سيارات'],
            ['authority_id' => 17,    'name' => 'ورشة'],
            ['authority_id' => 18,    'name' => 'صراف'],
            ['authority_id' => 19,    'name' => 'مصنع'],
            ['authority_id' => 20,    'name' => 'مدرسة'],
            ['authority_id' => 21,    'name' => 'مستشفى، مركز صحي'],
            ['authority_id' => 22,    'name' => 'محطة كهرباء'],
            ['authority_id' => 23,    'name' => 'برج اتصالات'],
            ['authority_id' => 24,    'name' => 'محطة'],
            ['authority_id' => 25,    'name' => 'مزرعة'],
            ['authority_id' => 26,    'name' => 'عمارة '],
        ];
        foreach ($data as $item) {
            $category = Category::query()->where('name', 'like', "%" . $item['name'] . "%")->first();
            if ($category) {
                $category->update(['authority_id' => $item['authority_id']]);
            } else {
                Category::create([
                    'name' => $item['name'],
                    'authority_id' => $item['authority_id'],
                    'icon' => '#',
                    'background' => '#'
                ]);
            }
        }
        Region::insert([
            [
                "authority_id" => "1",
                "name" => "الرياض",
                "lat" => "24.731864",
                "lng" => "46.774292"
            ],
            [
                "authority_id" => "2",
                "name" => "مكة المكرمة",
                "lat" => "21.406328",
                "lng" => "39.809088"
            ],
            [
                "authority_id" => "3",
                "name" => "المدينة المنورة",
                "lat" => "24.427145",
                "lng" => "39.649658"
            ],
            [
                "authority_id" => "4",
                "name" => "القصيم",
                "lat" => "26.338499",
                "lng" => "43.965396"
            ],
            [
                "authority_id" => "5",
                "name" => "المنطقة الشرقية",
                "lat" => "26.372185",
                "lng" => "49.993286"
            ],
            [
                "authority_id" => "6",
                "name" => "عسير",
                "lat" => "18.20848",
                "lng" => "42.533569"
            ],
            [
                "authority_id" => "7",
                "name" => "تبوك",
                "lat" => "28.401064",
                "lng" => "36.573486"
            ],
            [
                "authority_id" => "8",
                "name" => "حائل",
                "lat" => "27.527758",
                "lng" => "41.698608"
            ],
            [
                "authority_id" => "9",
                "name" => "الحدود الشماليه",
                "lat" => "30.977609",
                "lng" => "41.011962"
            ],
            [
                "authority_id" => "10",
                "name" => "جازان",
                "lat" => "16.890959",
                "lng" => "42.548375"
            ],
            [
                "authority_id" => "11",
                "name" => "نجران",
                "lat" => "17.489489",
                "lng" => "44.134333"
            ],
            [
                "authority_id" => "12",
                "name" => "الباحة",
                "lat" => "20.014645",
                "lng" => "41.456909"
            ],
            [
                "authority_id" => "13",
                "name" => "الجوف",
                "lat" => "29.971888",
                "lng" => "40.200476"
            ]



        ]);

    }
}