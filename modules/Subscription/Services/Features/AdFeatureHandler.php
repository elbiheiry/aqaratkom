<?php

namespace Modules\Subscription\Services\Features;

use App\Exceptions\NoActiveSubscriptionException;
use App\Exceptions\PackageFeatureIsExpired;
use HasActiveSubscription;
use IActiveSubscription;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Subscription\Contracts\Features\IFeatureHandler;
use Modules\Subscription\Entities\SubscriptionFeature;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Subscription\Services\UsageService;

class AdFeatureHandler implements IFeatureHandler, IActiveSubscription
{
    use HasActiveSubscription;
    //add is from package or not
    public function handle(SubscriptionFeature $feature, ?Model $implemented = null)
    {
        DB::transaction(function () use ($feature, $implemented) {
            $this->check();
            //check on available remaining count
            if ($feature->remaining_count <= 0) {
                throw new PackageFeatureIsExpired();
            }
            $ad = $implemented;

            if ($ad->is_featured) {
                $ad->update([
                    'featured_expires_at' => Carbon::parse($ad->featured_expires_at)->addDays($feature->feature_value['days']),
                ]);
            } else
                $ad->update([
                    'is_featured' => true,
                    'featured_at' => now(),
                    'featured_expires_at' => now()->addDays($feature->feature_value['days']),
                ]);
            $feature->remaining_count--;
            $feature->save();
            UsageService::create($feature->feature_type, $ad, true);
        });
    }
}
