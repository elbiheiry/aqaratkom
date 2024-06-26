<?php

namespace Modules\Auth\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Modules\Setting\Services\SettingsService;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Subscription\Transformers\SubscriptionShowResource;
use Modules\Users\Transformers\CompanyShowResource;

class AuthUserResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // $activeSubscription = SubscriptionService::getActiveSubscription();
        $subscription =
            SubscriptionService::getActiveSubscription($this->id);

        $data =  [
            'id' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'profile' => $this->formattedProfile,
            'phone' => $this->phone,
            'created_at' => $this->formattedSince,
            'token' => $this->createToken('access token')->plainTextToken,
            'type' => $this->type,
            'is_subscribed' => !is_null($subscription),
            'subscription' =>  !is_null($subscription) ? new SubscriptionShowResource($subscription) : null,
            // 'license_price' => 0,

            'unread_notifications' => $this->unreadNotifications()->count(),
        ];
        return $data;
    }
}
