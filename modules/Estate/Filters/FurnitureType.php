<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class FurnitureType
{
    public function handle($request, Closure $next)
    {
        if (request()->has('furniture_type') && count(request()->get('furniture_type')) && request()->get('furniture_type')[0] != null) {
            $type = request()->get('furniture_type');

            return $next($request)->whereIn('ads.furniture_type', $type);
            // ->where('ads.ad_type_id', $dataTypes[$type]);
        }
        return $next($request);
    }
}