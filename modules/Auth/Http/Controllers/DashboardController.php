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
use Modules\Auction\Entities\Bid;
use Modules\Auth\Entities\CompanyProfile;
use Modules\Auth\Entities\MarketerProfile;
use Modules\Category\Entities\Category;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $adsCount = Ad::status('approved')->count(['id']);
        $adsCountType = Ad::select(['users.type as user_type', DB::raw('Count(ads.id) as ads_count')])
            ->join('users', 'users.id', '=', 'ads.user_id')
            ->status('approved')
            ->groupBy('users.type')
            ->get()
            ->keyBy('user_type')
            ->toArray();
        $adTypeCount = Ad::select(['type as ad_type', DB::raw('Count(id) as ads_count')])
            ->status('approved')
            ->groupBy('type')
            ->get()
            ->keyBy('ad_type')
            ->toArray();
        $sellAds = Ad::join('estates', 'estates.id', '=', 'ads.estate_id')
            ->status('approved')
            ->where('ads.type', 'sell')
            ->groupBy('category_id')
            ->select([DB::raw('Count(ads.id) as ads_count'), 'category_id'])
            ->get()
            ->keyBy('category_id')
            ->toArray();

        $rentAds = Ad::join('estates', 'estates.id', '=', 'ads.estate_id')
            ->status('approved')
            ->where('ads.type', 'rent')
            ->groupBy('category_id')
            ->select([DB::raw('Count(ads.id) as ads_count'), 'category_id'])
            ->get()
            ->keyBy('category_id')
            ->toArray();
        $categories = Category::select(['id', 'name'])->get();

        if (!isset($adTypeCount['rent']))
            $adTypeCount['rent'] = ['ads_count' => 0];

        if (!isset($adTypeCount['sell']))
            $adTypeCount['sell'] = ['ads_count' => 0];
        if (!isset($adsCountType['owner']))
            $adsCountType['owner'] = [
                'ads_count' => 0
            ];
        if (!isset($adsCountType['admin']))
            $adsCountType['admin'] = [
                'ads_count' => 0
            ];
        if (!isset($adsCountType['company']))
            $adsCountType['company'] = [
                'ads_count' => 0
            ];
        if (!isset($adsCountType['marketer']))
            $adsCountType['marketer'] = [
                'ads_count' => 0
            ];
        $totalAds = $adsCountType['company']['ads_count'] + $adsCountType['marketer']['ads_count'] + $adsCountType['owner']['ads_count'] + $adsCountType['admin']['ads_count'];
        if ($totalAds == 0)
            $totalAds = 1;
        $auctionsCount = Auction::closed(0)->count(['id']);
        $marketers = MarketerProfile::count();
        $companies = CompanyProfile::count();
        $latestAds = Ad::select(['estate_id', 'user_id', 'owner_name'])
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'title']),
                'owner' => fn ($query) => $query->select(['id', 'name', 'profile'])
            ])
            ->status('approved')
            ->latest()
            ->limit(6)
            ->get();
        return view('auth::admin.dashboard', compact(
            'adsCount',
            'auctionsCount',
            'companies',
            'marketers',
            'adsCountType',
            'totalAds',
            'adTypeCount',
            'latestAds',
            'sellAds',
            'rentAds',
            'categories',
        ));
    }
}
