<?php

namespace Modules\Subscription\Services;

use Exception;
use Modules\Auth\Entities\User;
use Modules\Subscription\Entities\Package;
use Modules\Subscription\Entities\Subscription;
use Modules\Subscription\Enums\SubscriptionStatusEnum;

class SubscriptionService
{
  /**
   * User subscription.
   *
   * @param  \Modules\Auth\Entities\User  $user
   * @param  \Modules\Subscription\Entities\Package  $package
   * @return \Modules\Subscription\Entities\Subscription
   */
  public static function subscribe(User $user, Package $package)
  {
    if ($currentSubscription = $user->activeSubscription()) {
      self::changeState($currentSubscription, SubscriptionStatusEnum::SUSPENDED);
    }
    $subscription = $user->subscriptions()->create([
      'status' => SubscriptionStatusEnum::PENDING,
      'start_at' => now(),
      'end_at' => $package->type == 'monthly' ? now()->addMonth(1) : now()->addYear(1)
    ]);

    $subscription->package()->associate($package);
    return $subscription;
  }

  /**
   * Change subscription status
   *
   * @param  \Modules\Subscription\Entities\Subscription $subscription
   * @param  String $state
   * @return Boolean 
   */
  public static function changeState(Subscription &$subscription, $state)
  {
    $changed = $subscription->update(['status' => $state]);
    $subscription->refresh();
    return $changed;
  }
}
