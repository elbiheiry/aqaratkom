<?php

namespace Modules\Subscription\Services\Features;

interface IFeatureHandler
{
    public function getFeatureValue($feature);
}