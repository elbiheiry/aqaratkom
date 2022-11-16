<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Auth\Entities\User;
use App\Http\Controllers\Controller;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Http\Requests\ForgotPasswordRequest;
use Modules\Auth\Transformers\OtpResource;

class ForgotPasswordController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function __invoke(ForgotPasswordRequest $request)
    {

        $otp = AuthService::generateOtp($request->phone);
        // Send OTP SMS
        return new OtpResource($otp);
    }
}
