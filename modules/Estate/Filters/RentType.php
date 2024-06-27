<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class RentType
{
    public function handle($request, Closure $next)
    {
        if (request()->has('rent_type') && count(request()->get('rent_type')) && request()->get('rent_type')[0] != null) {
            $type = request()->get('rent_type');

            return $next($request)->whereIn('ads.rent_type', $type);
            // ->where('ads.ad_type_id', $dataTypes[$type]);
        }
        return $next($request);
    }
}
