<?php

namespace Modules\Users\Http\Controllers\Admin;

use App\Services\MsegatService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Entities\User;

class SMSUserController extends Controller
{
    public function sendSMS(Request $request)
    {
        $user = User::firstWhere('uuid', $request->get('user_id'));
        $phone = $user->phone;
        MsegatService::sendSMS($phone, $request->get('title'));

        return redirect()->back();
    }
    public function sendMultiple(Request $request)
    {
        $users = User::select(['phone'])->where('type', $request->get('type'))->get()->pluck('phone')->toArray();
        $phone = implode(',', $users);
        MsegatService::sendSMS($phone, $request->get('title'));
    }
}
