<?php

namespace Modules\Ad\Enums;

enum AdNotificationReasonEnum: string
{
    case NewMarketing = "NewMarketing";
    case SoldProperty = "SoldProperty";
    case RentedProperty = "RentedProperty";
    case TransferredProperty = "TransferredProperty";
    case IncorrectAdvertising = "IncorrectAdvertising";
    case Other = "Other";
}