<?php

namespace Modules\Auction\Exceptions;

use Exception;
use Illuminate\Http\Response;

class BidIsPendingException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */

    public function render()
    {
        return response(["message" => __('messages.request_is_not_approved_yet')], Response::HTTP_BAD_REQUEST);
    }
}