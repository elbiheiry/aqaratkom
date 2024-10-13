<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Bathroom
{
    public function handle($request, Closure $next)
    {
        if (request()->has('bathroom') && request()->get('bathroom')[0] != null) {
            return $next($request)->whereIn('bathroom', request()->get('bathroom'));
        }
        return $next($request);
    }
}
