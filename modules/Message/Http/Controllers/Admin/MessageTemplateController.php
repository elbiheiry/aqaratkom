<?php

namespace Modules\Message\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Message\Entities\MessageTemplate;
use Modules\Message\Http\Requests\MessageTemplateRequest;

class MessageTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $templates = MessageTemplate::paginate(20);
        return view('message::templates.index', [
            'templates' => $templates
        ]);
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
     * @param MessageTemplateRequest $request
     * @return Renderable
     */
    public function store(MessageTemplateRequest $request)
    {
        MessageTemplate::create($request->validated());

        return \success_add('messages-template.index');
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
     * @param MessageTemplate $messageTemplate
     * @return Renderable
     */
    public function edit(MessageTemplate $template)
    {
        return view('message::templates.edit', [
            'template' => $template
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param MessageTemplateRequest $MessageTemplateRequest
     * @param MessageTemplate $template
     * @return Renderable
     */
    public function update(MessageTemplateRequest $messageTemplateRequest, MessageTemplate $template)
    {
        $template->update($messageTemplateRequest->validated());

        return \success_update('messages-template.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param MessageTemplate $template
     * @return Renderable
     */
    public function destroy(MessageTemplate $template)
    {
        $template->delete();
        return \success_delete('messages-template.index');
    }
}
