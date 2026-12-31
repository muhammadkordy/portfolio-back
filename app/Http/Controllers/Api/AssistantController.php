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
            'mode'               => 'nullable|in:brief,chat',
            'page'               => 'nullable|string|max:120',
            'context'            => 'nullable|string|max:3000',
            'messages'           => 'required|array|min:1|max:30',
            'messages.*.role'    => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:4000',
        ]);

        if (! $ai->configured()) {
            return response()->json(['ok' => false, 'reason' => 'not_configured'], 200);
        }

        // The conversation must end with the visitor's message.
        $messages = array_values($data['messages']);
        if (end($messages)['role'] !== 'user') {
            return response()->json(['ok' => false, 'reason' => 'bad_request'], 422);
        }

        $system = $knowledge->systemPrompt(
            $data['lang'] ?? 'ar',
            $data['mode'] ?? 'chat',
            (string) ($data['page'] ?? ''),
            (string) ($data['context'] ?? ''),
        );

        $reply = $ai->generate($system, $messages, 900);

        if ($reply === null) {
            return response()->json(['ok' => false, 'reason' => 'unavailable'], 200);
        }

        // House rule: never the em dash.
        $reply = str_replace(["\u{2014}", "\u{2013}"], "،", $reply);

        return response()->json(['ok' => true, 'reply' => trim($reply)]);
    }
}
