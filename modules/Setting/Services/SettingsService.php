<?php

namespace Modules\Setting\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Setting\DataTransferObjects\SettingsCollectionDTO;
use Modules\Setting\Entities\Settings;

class SettingsService
{
    public function update(string $group, SettingsCollectionDTO $settingsCollectionDTO)
    {
        Settings::upsert($settingsCollectionDTO->format($group), ['key']);
        Cache::forget('settings');
    }
    public function cache()
    {
        return Cache::rememberForever('settings', function () {
            $formattedData = [];
            $settings = Settings::select(['key', 'group', 'value'])->get()->toArray();
            foreach ($settings as $setting) {
                $group = $setting['group'];
                $key = $setting['key'];
                $formattedData[$group][$key] = $setting;
            }
            return $formattedData;
        });
    }
    public function get(string $group): array
    {
        return $this->cache()[$group];
    }
}