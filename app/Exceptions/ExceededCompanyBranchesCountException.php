<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;

class ExceededCompanyBranchesCountException extends Exception
{
    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */

    public function render()
    {
        return response(["message" => __('messages.exceeded_branches_count')], Response::HTTP_BAD_REQUEST);
    }
}