<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Type
{
    public function handle($request, Closure $next)
    {
        if (request()->get('type') != null) {
            $type = request()->get('type');

            return $next($request)->where('ads.type', $type);
            // ->where('ads.ad_type_id', $dataTypes[$type]);
        }
        return $next($request);
    }
}
