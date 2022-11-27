<?php


namespace Modules\Estate\Sort;

use Closure;

class Recent
{
    public function handle($request, Closure $next)
    {
        if (request()->has('sort') && request()->get('sort') == 2) {
            return $next($request)->orderByDesc('accepted_at');
        }
        return $next($request);
    }
}
