<?php

namespace App\Services;

use App\Models\Nafath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NafathService
{

    public static function createRequest(string $nationalID)
    {

        $requestID = Str::uuid()->toString();
        $nafath = Nafath::create([
            "requestId" => $requestID,
            "nationalId" => $nationalID,
            'data' => json_encode([]),
        ]);

        $response = Http::withHeaders([
            'APP-ID' => config('nafath.id'),
            'APP-KEY' => config('nafath.secret'),
        ])->post('https://nafath.api.elm.sa/stg/api/v1/mfa/request?local=ar&requestId=' . $requestID, [
            "nationalId" => $nationalID,
            "service" => "RecipientApprovalWithoutBio",
        ]);
        if ($response->successful()) {
            $nafath->update([
                'data' => json_encode($response->json()),
                'random' => $response->json()['random'],
                'transId' => $response->json()['transId'],
            ]);
            return response()->json([
                'random' => $response->json()['random'],
            ]);
        }
        if ($response->clientError()) {
            $nafath->update([
                'data' => json_encode($response->json()),
            ]);
            return response()->json(['message' => __('messages.something_happened')], 422);
        }
        return response()->json(['message' => __('messages.something_happened')], 422);
    }
}
