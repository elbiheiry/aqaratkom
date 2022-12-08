<?php

namespace Modules\Setting\Http\Controllers\Api;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Setting\Services\SettingsService;
use Modules\Setting\Transformers\SettingResource;

class SettingController extends Controller
{
    public function __invoke()
    {
        $settingsService = new SettingsService();
        $contactUsSettings = $settingsService->get('contact-us');
        $auctionSettings = $settingsService->get('auction');
        $settings = [
            ...$contactUsSettings, ...$auctionSettings
        ];
        $formattedSettings = [];
        foreach ($settings as $setting) {
            $formattedSettings[$setting['key']] = $setting['value'];
        }

        return response()->json($formattedSettings);
    }
}