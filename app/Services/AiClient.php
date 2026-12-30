<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * One AI client for the whole site, with three interchangeable providers (set AI_PROVIDER in .env):
 *  - groq   : free tier, no card (console.groq.com), OpenAI-compatible
 *  - openai : ChatGPT models, paid per use (platform.openai.com)
 *  - gemini : Google, free tier (aistudio.google.com)
 * Keys live only in .env and never reach the browser.
 */
class AiClient
{
    public function provider(): string
    {
        $p = strtolower((string) config('services.ai.provider', ''));
        if ($p === '' && (string) config('services.gemini.key') !== '') {
            return 'gemini'; // older .env files that only have GEMINI_API_KEY
        }

        return $p;
    }

    private function key(): string
    {
        return $this->provider() === 'gemini' && (string) config('services.ai.key') === ''
            ? (string) config('services.gemini.key')
            : (string) config('services.ai.key');
    }

    private function model(): string
    {
        $m = (string) config('services.ai.model', '');
        if ($m !== '') {
            return $m;
        }

        return match ($this->provider()) {
            'groq' => 'llama-3.3-70b-versatile',
            'openai' => 'gpt-4o-mini',
            default => (string) config('services.gemini.model', 'gemini-flash-latest'),
        };
    }

    public function configured(): bool
    {
        return in_array($this->provider(), ['groq', 'openai', 'gemini'], true) && $this->key() !== '';
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages  role is "user" or "assistant".
     */
    public function generate(string $system, array $messages, int $maxTokens = 700): ?string
    {
        if (! $this->configured()) {
            return null;
        }

        try {
            return $this->provider() === 'gemini'
                ? $this->gemini($system, $messages, $maxTokens)
                : $this->openAiCompatible($system, $messages, $maxTokens);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    private function openAiCompatible(string $system, array $messages, int $maxTokens): ?string
    {
        $base = $this->provider() === 'groq' ? 'https://api.groq.com/openai/v1' : 'https://api.openai.com/v1';
        $chat = [['role' => 'system', 'content' => $system]];
        foreach ($messages as $m) {
            $chat[] = ['role' => $m['role'] === 'assistant' ? 'assistant' : 'user', 'content' => $m['content']];
        }

        $response = Http::timeout(30)->withToken($this->key())->post("{$base}/chat/completions", [
            'model' => $this->model(),
            'messages' => $chat,
            'max_completion_tokens' => max($maxTokens, 1200),
        ]);

        if (! $response->successful()) {
            report(new \RuntimeException($this->provider().' error '.$response->status().': '.mb_substr($response->body(), 0, 300)));

            return null;
        }

        $text = (string) $response->json('choices.0.message.content', '');

        return $text !== '' ? trim($text) : null;
    }

    private function gemini(string $system, array $messages, int $maxTokens): ?string
    {
        $contents = [];
        foreach ($messages as $m) {
            $contents[] = ['role' => $m['role'] === 'assistant' ? 'model' : 'user', 'parts' => [['text' => $m['content']]]];
        }

        $response = Http::timeout(30)
            ->withHeaders(['x-goog-api-key' => $this->key()])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/'.$this->model().':generateContent', [
                'systemInstruction' => ['parts' => [['text' => $system]]],
                'contents' => $contents,
                'generationConfig' => ['maxOutputTokens' => $maxTokens],
            ]);

        if (! $response->successful()) {
            report(new \RuntimeException('Gemini error '.$response->status().': '.mb_substr($response->body(), 0, 300)));

            return null;
        }

        $text = collect($response->json('candidates.0.content.parts', []))->pluck('text')->filter()->implode('');

        return $text !== '' ? trim($text) : null;
    }
}
