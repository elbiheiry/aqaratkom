<?php

namespace Modules\Users\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Entities\User;
use Modules\Users\Http\Requests\UpdateMarketerRequest;
use Modules\Users\Services\UsersService;

class MarketersController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $usersService = new UsersService();
        $marketers = $usersService->getMarketers();
        return view('users::marketers.index', compact('marketers'));
    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(User $user)
    {
        return view('users::marketers.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateMarketerRequest $request, User $user)
    {
        $user->update($request->validated());
        $user->marketerProfile()->update($request->only(['whatsapp_number', 'advertisement_number']));
        return success_update('marketer.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(User $user)
    {
        $user->delete();
        return \success_delete('marketer.index');
    }
}