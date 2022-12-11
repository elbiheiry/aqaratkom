<?php

namespace Modules\Auction\Exceptions;

use Exception;
use Illuminate\Http\Response;

class BidIsNotEnoughException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */

    public function render()
    {
        return response(["message" => __('messages.bid_amount_is_not_valid')], Response::HTTP_BAD_REQUEST);
    }
}