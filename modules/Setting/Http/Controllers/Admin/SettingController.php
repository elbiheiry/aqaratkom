<?php

namespace Modules\Setting\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Setting\Entities\Settings;
use Modules\Setting\Http\Requests\UpdateApiRequest;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function apis()
    {
        $settings = Settings::group('apis')->get()->keyBy('key')->toArray();
        return view('setting::apis', compact('settings'));
    }

    public function updateApis(UpdateApiRequest $request)
    {
        dd($request->all());
    }

    public function contactUs()
    {
    }
    public function updateContactUs()
    {
    }

    public function auction()
    {
    }
    public function updateAuction()
    {
    }
}