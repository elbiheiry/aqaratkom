<?php

namespace Modules\Users\Filters;

use Closure;
use Illuminate\Http\Request;

class NameSearch
{
    public function handle($request, Closure $next)
    {
        if (request()->has('search')) {
            $search = request()->get('search');
            return $next($request)->where('name', 'like', "%" . $search . "%")
                ->orWhere('id', $search);
        }
        return $next($request);
    }
}
