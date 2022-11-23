<?php

namespace Modules\Auth\Http\Controllers\Api;

use Modules\Auth\Http\Requests\RegisterRequest;
use Modules\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Modules\Auth\Transformers\AuthUserResource;

class RegisteredUserController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function __invoke(RegisterRequest $request)
    {
        return new AuthUserResource(AuthService::register($request->credentials()));
    }
}
