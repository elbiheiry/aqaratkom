<?php

namespace Modules\Auction\Enums;


enum BidStatusEnum: string
{
  case PENDING = 'pending';
  case APPROVED = 'approved';
  case CANCELED = 'canceled';
  case CLOSED = 'closed';
}
