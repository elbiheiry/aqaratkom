<?php

namespace Modules\Ad\Enums;


enum AdStatusEnum: string
{
    case PENDING    = 'pending';
    case APPROVED   = 'approved';
    case CANCELED   = 'canceled';
    case CLOSED     = 'closed';
}