<?php

namespace Modules\Subscription\Contracts\Features;

use Illuminate\Database\Eloquent\Model;
use Modules\Package\Enums\PackageFeatureTypeEnum;
use Modules\Subscription\Entities\SubscriptionFeature;

interface IFeatureHandler
{
    public function handle(SubscriptionFeature $feature, ?Model $implemented = null);
}
