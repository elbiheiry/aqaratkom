<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Http\Requests\LoginRequest;

class AuthenticatedTokenController extends Controller
{
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(LoginRequest $request)
    {
        return AuthService::login($request->validated());
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Request $request)
    {
        return AuthService::logout($request->user());
    }
}
