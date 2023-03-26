<?php

namespace Modules\Auth\Services;

use Modules\Auth\Entities\User;
use Modules\Auth\Http\Requests\Api\RegisterRequest;

class MarketerProfileService
{
    public static function create(RegisterRequest $request, User $user)
    {
        $user->marketerProfile()->create($request->validated());
    }
}
