<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

class InvalidOtpException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function render()
    {
        return response(["message" => "Invalid otp"], Response::HTTP_BAD_REQUEST);
    }
}
