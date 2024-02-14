<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;

class TransactionIsPaidException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */

    public function render()
    {
        if (request()->is('api/*'))
            return response(["message" => __('messages.service_is_paid_before')], Response::HTTP_BAD_REQUEST);
    }
}
