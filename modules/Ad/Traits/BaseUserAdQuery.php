<?php

namespace Modules\Ad\Traits;

use Modules\Ad\Entities\Ad;
use Modules\AdLicense\Entities\AdLicense;

trait BaseUserAdQuery
{
    public function baseUserAdQuery()
    {

        return
            Ad::select(['estate_id', 'uuid', 'ads.type',  'accepted_at', 'price',  'status', 'payment_type', 'furniture_type', 'rent_type'])
            ->join('estates', 'estates.id', '=', 'ads.estate_id')
            ->with([
                'estate' => fn ($query) => $query->select(['id', 'city_id', 'category_id', 'area', 'title', 'address', 'lat', 'long', 'bedroom']),
                'estate.media' => fn ($query) => $query->select(['estate_id', 'url', 'storage_location', 'type', 'new_url']),
                'estate.category' => fn ($query) => $query->select(['id', 'name']),
                'estate.city' => fn ($query) => $query->select(['id', 'name']),
                'licenseInvoice',
            ]);
    }
}
