<?php

namespace Modules\BotQuestion\Http\Api\V1\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BotQuestion\Services\BotQuestionService;

class BotQuestionController extends Controller
{
    public function show(string $content)
    {
        $service = new BotQuestionService();
        $question = isset($service->getAll()[$content]) ? $service->getAll()[$content] : null;
        if (is_null($question))
            abort(404);
        return response()->json([
            'data' => $question,
        ]);
    }
}