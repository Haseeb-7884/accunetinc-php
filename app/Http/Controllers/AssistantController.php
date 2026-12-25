<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\Http\JsonResponse;

/** The chat assistant's messages, loaded the first time a visitor opens the chat. */
class AssistantController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(Content::assistant())->header('Cache-Control', 'public, max-age=300');
    }
}
