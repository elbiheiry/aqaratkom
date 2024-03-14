<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;

class AdDetailsIsNotCorrectException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */

    public function render()
    {
        if (request()->is('api/*')) {

            return response(["message" => __('messages.ad_details_is_not_valid')], Response::HTTP_BAD_REQUEST);
        } else {
            return redirect()->back()->with('error', __('messages.ad_details_is_not_valid'));
        }
    }
}
