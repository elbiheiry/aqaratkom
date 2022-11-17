<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Bedroom
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('bedroom')) {
            return $next($request)->whereBetween('bedroom', $request->get('bedroom'));
        }
        return $next($request);
    }
}