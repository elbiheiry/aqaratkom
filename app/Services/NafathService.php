<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NafathService
{

    public static function createRequest(string $nationalID)
    {

        return Http::withHeaders([
            'APP-ID' => config('nafath.id'),
            'APP-KEY' => config('nafath.secret'),
        ])->post('https://nafath.api.elm.sa/stg/api/v1/mfa/request?local=ar&requestId=' . Str::uuid()->toString(), [
            "nationalId" => $nationalID,
            "service" => "Login",
        ])->json();
    }
}
