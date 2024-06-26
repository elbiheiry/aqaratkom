<?php

namespace Modules\Ad\Traits;

use Modules\Ad\Entities\Ad;
use Modules\AdLicense\Entities\AdLicense;

trait BaseUserAdQuery
{
    public function baseUserAdQuery()
    {

        return
            Ad::select(['estate_id', 'uuid', 'ads.type',  'accepted_at', 'price',  'status',  'instrument_number', 'advertiser_relation', 'license_number', 'is_license_request', 'is_licensed', 'ad_type_id'])
            ->join('estates', 'estates.id', '=', 'ads.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type', 'new_url']),
                'estate.category' => fn ($query) => $query->select(['id', 'name']),
                'estate.city' => fn ($query) => $query->select(['id', 'name']),
                'licenseInvoice',
            ]);
    }
    public function baseUserAdLicenseQuery()
    {
        return
            AdLicense::select(['estate_id', 'uuid', 'ad_licenses.type',  'accepted_at', 'price',  'status',  'instrument_number', 'advertiser_relation', 'license_number'])
            ->join('estates', 'estates.id', '=', 'ad_licenses.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type', 'new_url']),
                'estate.category' => fn ($query) => $query->select(['id', 'name']),
                'estate.city' => fn ($query) => $query->select(['id', 'name']),
                // 'subtype:id,name',
                'licenseInvoice',
            ]);
    }
}
