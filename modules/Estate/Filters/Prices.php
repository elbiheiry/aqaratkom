<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class Prices
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('prices')) {
            return $next($request)->whereBetween('price', $request->get('prices'));
        }
        return $next($request);
    }
}