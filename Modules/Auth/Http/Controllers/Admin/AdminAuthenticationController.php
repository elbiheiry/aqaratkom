<?php

namespace Modules\Auth\Http\Controllers\Admin;

use Illuminate\Routing\Controller;

class AdminAuthenticationController extends Controller
{
    public function __invoke()
    {
        return view("auth::admin.login");
    }
}
