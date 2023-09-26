<?php

namespace Modules\Coupon\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\Coupon\Entities\Coupon;
use Modules\Coupon\Transformers\CouponResource;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        Validator::make($request->all(), [
            'coupon' => ['required', 'string', 'min:3', 'max:255']
        ]);

        $coupon = Coupon::where('code', $request->coupon)->first();
        \abort_if(!$coupon, 422, __('messages.coupon_not_found'));
        \abort_if($coupon->is_active == 0, 422, __('messages.coupon_not_active'));

        $now = Carbon::now();
        \abort_if(!$now->between($coupon->start_at, $coupon->expire_at), 422, __('messages.coupon_expired'));

        \abort_if(($coupon->max_use >= $coupon->current_usage) && ($coupon->current_usage != 0), 422, __('messages.coupon_expired'));
        return new CouponResource($coupon);
    }
}