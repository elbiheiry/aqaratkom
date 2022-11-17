<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Type
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('type')) {
            return $next($request)->where('type', $request->get('type'));
        }
        return $next($request);
    }
}