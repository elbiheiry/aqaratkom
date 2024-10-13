<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Usage
{
    public function handle($request, Closure $next)
    {
        if (request()->has('usage') && !is_null(request()->get('usage'))) {
            $usage = request()->get('usage');

            return $next($request)->where('ads.usage', $usage);
        }
        return $next($request);
    }
}
