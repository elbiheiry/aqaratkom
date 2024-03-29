<?php

namespace Modules\Message\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Entities\User;
use Modules\Message\Entities\Group;
use Modules\Message\Http\Requests\GroupRequest;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $groups = Group::paginate(20);

        return view('message::groups.index', ['groups' => $groups]);
    }


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $users = User::all()->whereIn('type', ['customer', 'company', 'marketer', 'owner']);
        return view('message::groups.create', ['users' => $users]);
    }

    public function users(Request $request)
    {
        $users = User::query();

        if ($request->type) {
            $users = $users->whereIn('type', $request->type);
        }

        if ($request->account != __('admin.select', ['attribute' => __('admin.authorize_status')])) {
            $users = $users->where('is_authorized', $request->account);
        }

        $users = $users->get();

        return view('message::groups.users', ['users' => $users])->render();
    }

    /**
     * Store a newly created resource in storage.
     * @param GroupRequest $request
     * @return Renderable
     */
    public function store(GroupRequest $request)
    {
        $group = Group::create([
            'name' => $request->name
        ]);

        $group->users()->attach($request->selectusers);

        return \success_add('messages-group.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('message::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param Group $group
     * @return Renderable
     */
    public function edit(Group $group)
    {
        $users = $group->users;

        return view('message::groups.edit', ['users' => $users, 'group' => $group]);
    }

    /**
     * Update the specified resource in storage.
     * @param GroupRequest $request
     * @param Group $group
     * @return Renderable
     */
    public function update(GroupRequest $request, Group $group)
    {
        $group->update([
            'name' => $request->name
        ]);

        $group->users()->sync($request->selectusers);

        return \success_update('messages-group.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Group $group
     * @return Renderable
     */
    public function destroy(Group $group)
    {
        $group->delete();
        return \success_delete('messages-group.index');
    }
}
