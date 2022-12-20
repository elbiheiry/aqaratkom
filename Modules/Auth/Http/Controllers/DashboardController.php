<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Entities\AdReport;
use Modules\Ad\Entities\AdVisit;
use Modules\Auction\Entities\Auction;
use Modules\Auth\Entities\CompanyProfile;
use Modules\Auth\Entities\MarketerProfile;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $adsCount = Ad::select(['users.type', DB::raw('Count(ads.id) as ads_count')])
            ->join('users', 'users.id', '=', 'ads.user_id')
            ->status('approved')
            ->groupBy('users.type')
            ->get();
        dd($adsCount);
        $auctionsCount = Auction::closed(0)->count(['id']);
        $marketers = MarketerProfile::count();
        $companies = CompanyProfile::count();
        return view('auth::admin.dashboard', compact('adsCount', 'auctionsCount', 'companies', 'marketers'));
    }
}