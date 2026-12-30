<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Free instant lead alerts through a Telegram bot (create it with @BotFather).
 * Set TELEGRAM_BOT_TOKEN and TELEGRAM_CHAT_ID in .env; if they are empty nothing is sent.
 */
class LeadNotifier
{
    public function configured(): bool
    {
        return (string) config('services.telegram.bot_token') !== '' && (string) config('services.telegram.chat_id') !== '';
    }

    public function send(string $text): void
    {
        if (! $this->configured()) {
            return;
        }

        try {
            Http::timeout(10)->post(
                'https://api.telegram.org/bot'.config('services.telegram.bot_token').'/sendMessage',
                ['chat_id' => config('services.telegram.chat_id'), 'text' => mb_substr($text, 0, 4000), 'disable_web_page_preview' => true]
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
