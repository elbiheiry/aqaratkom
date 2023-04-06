<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Type
{
    public function handle($request, Closure $next)
    {
        if (request()->has('type') && request()->get('type') != null) {
            // if (request()->get('ad_type')) {
            return $next($request)->where('ads.type', request()->get('type'));
            // }
        }
        return $next($request);
    }
}