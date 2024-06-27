<?php

namespace Modules\Estate\Filters;

use Closure;
use Illuminate\Http\Request;

class PaymentType
{
    public function handle($request, Closure $next)
    {
        if (request()->has('payment_type') && count(request()->get('payment_type')) && request()->get('payment_type')[0] != null) {
            $type = request()->get('payment_type');

            return $next($request)->whereIn('ads.payment_type', $type);
            // ->where('ads.ad_type_id', $dataTypes[$type]);
        }
        return $next($request);
    }
}