<?php

namespace Modules\Ad\Enums;

enum AdNotificationTypeEnum: string
{
    case DisplayAd = "DisplayAd";
    case CancelAd = "CancelAd";
    case UpdateAd = "UpdateAd";
}
