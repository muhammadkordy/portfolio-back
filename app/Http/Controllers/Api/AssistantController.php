<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AiClient;
use App\Services\SiteKnowledge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function status(AiClient $ai): JsonResponse
    {
        return response()->json(['enabled' => $ai->configured()]);
    }

    public function chat(Request $request, AiClient $ai, SiteKnowledge $knowledge): JsonResponse
    {
        $data = $request->validate([
            'lang'               => 'nullable|in:ar,en',
            'messages'           => 'required|array|min:1|max:12',
            'messages.*.role'    => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:1200',
        ]);

        if (! $ai->configured()) {
            return response()->json(['ok' => false, 'reason' => 'not_configured'], 200);
        }

        // The conversation must end with the visitor's message.
        $messages = array_values($data['messages']);
        if (end($messages)['role'] !== 'user') {
            return response()->json(['ok' => false, 'reason' => 'bad_request'], 422);
        }

        $reply = $ai->generate($knowledge->systemPrompt($data['lang'] ?? 'ar'), $messages);

        if ($reply === null) {
            return response()->json(['ok' => false, 'reason' => 'unavailable'], 200);
        }

        return response()->json(['ok' => true, 'reply' => $reply]);
    }
}
