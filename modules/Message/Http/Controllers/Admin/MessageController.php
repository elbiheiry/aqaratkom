<?php

namespace Modules\Message\Http\Controllers\Admin;

use App\Services\MsegatService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Message\Entities\Group;
use Modules\Message\Entities\Message;
use Modules\Message\Entities\MessageTemplate;
use Modules\Message\Http\Requests\MessageRequest;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $templates = MessageTemplate::all('id', 'name');
        $groups = Group::all('id', 'name');
        $messages = Message::paginate(20);

        return view('message::index', ['templates' => $templates, 'groups' => $groups, 'messages' => $messages]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('message::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param MessageRequest $request
     * @return Renderable
     */
    public function store(MessageRequest $request)
    {
        $groups = Group::all()->whereIn('id', $request->groups);
        $template = MessageTemplate::find($request->template_id);
        $phones = [];

        foreach ($groups as $group) {
            foreach ($group->users as $user) {
                array_push($phones, str_replace('+', '', $user->phone));
            }
        }

        MsegatService::sendSMSToGroup(implode(',', $phones), $template->content);

        Message::create([
            'name' => $request->name,
            'message_template_id' => $request->template_id,
            'groups' => json_encode($request->groups)
        ]);

        return \success_add('messages-message.index');
    }

    public function sendToSingleUser(Request $request)
    {
        $request->validate([
            'phone' => 'required|regex:' . config('regex_validation.phone'),
            'message' => ['required']
        ]);

        MsegatService::sendSMS($request->phone, $request->message);

        return \success_add('messages-message.index');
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
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('message::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param Message $message
     * @return Renderable
     */
    public function destroy(Message $message)
    {
        $message->delete();

        return \success_delete('messages-message.index');
    }
}