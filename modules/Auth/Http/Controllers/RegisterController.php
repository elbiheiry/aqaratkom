<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function showForm()
    {
        return view('auth::front-end.register');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function store()
    {
        return redirect()->route('front.reset-password');
    }
}