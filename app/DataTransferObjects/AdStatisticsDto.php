<?php

namespace App\DataTransferObjects;

class AdStatisticsDto
{
    public function __construct(
        public int $adsCount = 0,
    ) {
    }
}
