<?php

namespace App\Services;

use App\Models\Nafath;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Modules\Auth\Entities\User;

class NafathService
{

    public static function createRequest(string $nationalID, string $type = 'verify', ?string $mobileToken = null)
    {

        $requestID = Str::uuid()->toString();
        $nafath = Nafath::create([
            "requestId" => $requestID,
            "nationalId" => $nationalID,
            'data' => json_encode([]),
            'user_id' => auth()->id(),
            'type' => $type,
            'mobile_token' => $mobileToken,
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
    public static function checkStatus(string $requestId, string $transID)
    {
        $nafath = Nafath::query()->where('requestId', $requestId)->where('transId', $transID)->latest('id')->first();

        if (is_null($nafath)) {
            return response()->json(['message' => __('messages.something_happened')], 422);
        }
        $response = Http::withHeaders([
            'APP-ID' => config('nafath.id'),
            'APP-KEY' => config('nafath.secret'),
        ])->post('https://nafath.api.elm.sa/stg/api/v1/mfa/request/status', [
            "nationalId" => $nafath->nationalId,
            "transId" => $transID,
            "random" => $nafath->random
        ]);
        if (!$response->successful()) {
            return;
        }
        if ($response->json()['status'] != 'COMPLETED')
            return;
        if ($nafath->type == 'verify') {

            User::query()->where('id', $nafath->user_id)->update(['is_authorized' => true]);
            return;
        }
        $user = Auth::loginUsingId($nafath->user_id);
        $token = $user->createToken('access token')->plainTextToken;
        //send fcm notification by mobile token
        // return response()->json(['message' => __('messages.something_happened')], 422);
    }
}
