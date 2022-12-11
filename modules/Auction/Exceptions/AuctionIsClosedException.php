<?php

namespace Modules\Auction\Exceptions;

use Exception;
use Illuminate\Http\Response;

class AuctionIsClosedException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */

    public function render()
    {
        return response(["message" => __('messages.auction_is_already_closed')], Response::HTTP_BAD_REQUEST);
    }
}