<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdReport;
use Modules\Ad\Entities\AdVisit;
use Modules\Auction\Entities\Auction;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $adsCount = Ad::select(['id'])
            ->status('approved')
            ->count(['id']);
        $auctionsCount = Auction::closed(0)->count(['id']);
        $adVisitsCount = AdVisit::count();
        $adReportsCount = AdReport::count();
        return view('auth::admin.dashboard', compact('adsCount', 'auctionsCount', 'adVisitsCount', 'adReportsCount'));
    }
}