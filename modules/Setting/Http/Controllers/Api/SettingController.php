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
        $settings = [
            ...$contactUsSettings
        ];
        $formattedSettings = [];

        foreach ($settings as $setting) {

            $formattedSettings[$setting['key']] = $setting['value'];
        }
        // $formattedSettings['indicators'] = '';
        return response()->json($formattedSettings);
    }
}
