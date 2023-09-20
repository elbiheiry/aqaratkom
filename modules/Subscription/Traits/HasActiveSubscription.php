<?php

namespace Modules\Subscription\Traits;

use App\Exceptions\NoActiveSubscriptionException;
use Modules\Subscription\Services\SubscriptionService;

trait HasActiveSubscription
{
    public function check(): bool
    {
        if (!$this->hasActiveSubscription()) {
            throw new NoActiveSubscriptionException();
        }

        return true;
    }

    public function hasActiveSubscription(): bool
    {
        return !is_null(SubscriptionService::getActiveSubscription());
    }
}