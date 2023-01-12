<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Type
{
    public function handle($request, Closure $next)
    {
        if (request()->has('type') && request()->get('type') != null) {
            return $next($request)->where('ads.type', request()->get('type'));
        }
        return $next($request);
    }
}