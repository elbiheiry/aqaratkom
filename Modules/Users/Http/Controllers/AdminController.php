<?php

namespace Modules\Users\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Entities\User;
use Modules\Users\Http\Requests\StoreAdminRequest;
use Modules\Users\Http\Requests\UpdateAdminRequest;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $admins = User::role('admin');
        if ($request->search) {
            $admins->where('name', 'like', "%{$request->search}%")
                ->where('email', 'like', "%{$request->search}%");
        }

        return view('users::admins.index', ['admins' => $admins->latest()->paginate()]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('users::admins.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StoreAdminRequest $request)
    {
        $user = User::create($request->merge([
            'type' => 'admin',
            'password' => Hash::make($request->password)
        ])->all());

        $user->assignRole('admin');

        if ($user) {
            session()->flash('success', __('admin_created_successfully'));
            return redirect()->route('admin.index');
        }
        abort(500);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('users::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(User $user)
    {
        return view('users::admins.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateAdminRequest $request, User $user)
    {
        $user->update($request->merge([
            'type' => 'admin',
            'password' => Hash::make($request->password)
        ])->all());

        if ($user) {
            session()->flash('success', __('admin_updated_successfully'));
            return redirect()->route('admin.index');
        }
        abort(500);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(User $user)
    {
        //
    }
}
