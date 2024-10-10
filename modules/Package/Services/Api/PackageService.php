<?php

namespace Modules\Package\Services\Api;

use Illuminate\Support\Facades\Cache;
use Modules\Package\Entities\Package;

class PackageService
{
    public function __construct() {}
    public static function getAll()
    {
        // return Cache::rememberForever($type . '-packages', function () use ($type) {
        return Package::with(['features'])->get();
        // });
    }
    public static function formatFeatures($features)
    {
        return $features->map(function ($feature) {
            if ($feature->type->value == 'ad_feature') {
                return [
                    'title' => __('features.formatting', ['ads' => get_arabic_number($feature->value['count']), 'days' => get_arabic_number($feature->value['days'])])[$feature->type->value],
                    'count' => get_arabic_number($feature->value['count']),
                    'days' => get_arabic_number($feature->value['days']),
                    'type' => $feature->type->value,
                ];
            }

            return [
                'title' => __('features.formatting', ['count' => get_arabic_number($feature->value['count'])])[$feature->type->value],
                'count' => get_arabic_number($feature->value['count']),
                'days' => 0,
                'type' => $feature->type->value,
            ];
        });
    }
}
