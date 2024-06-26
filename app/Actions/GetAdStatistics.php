<?php

namespace App\Actions;

use App\DataTransferObjects\AdStatisticsDto;
use Modules\Ad\Entities\Ad;
use Modules\AdLicense\Entities\AdLicense;

class GetAdStatistics
{
    /**
     * Handle the action.
     *Get Ads count by type
     *
     * @return AdStatisticsDto
     */
    public function handle(): AdStatisticsDto
    {
        $adsCount = Ad::status('approved')->count(['id']);
        return new AdStatisticsDto(
            $adsCount
        );
    }
}
