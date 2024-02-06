<?php

namespace Modules\Users\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Entities\User;

class ToggleBlockController extends Controller
{
    public function __invoke(Request $request, User $user)
    {
        $user->is_blocked = !$user->is_blocked;
        $user->save();
        return redirect()->back();
    }
}
