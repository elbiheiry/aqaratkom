<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Area
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('area')) {
            return $next($request)->whereBetween('area', $request->get('area'));
        }
        return $next($request);
    }
}