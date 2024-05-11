<?php

namespace Modules\EstateRequest\Enum;

enum EstateRequestPriceEnum: int
{
    case LessThan500 = 1;
    case From500To1000 = 2;
    case From1000To2000 = 3;
    case MoreThan2000 = 4;
}