<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NafathService
{
    public static function getLink()
    {
        return config('nafath.mode') == 'sandbox' ? "https://nafath.api.elm.sa/stg/" : "https://nafath.api.elm.sa/";
    }
    public static function createRequest(string $nationalID)
    {
        return
            Http::withHeaders([
                'APP-ID' => config('nafath.id'),
                'APP-KEY' => config('nafath.secret'),
            ])->post(static::getLink() . 'api/v1/mfa/request' . '?locale=ar&requestId=' . Str::uuid()->toString(), [
                "nationalId" => $nationalID,
                "service" => "Login",
            ]);
    }
}
