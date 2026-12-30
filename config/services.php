<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    // AI used by Bawsala, proposal drafts and podcast scripts. AI_PROVIDER = groq | openai | gemini.
    'ai' => [
        'provider' => env('AI_PROVIDER', ''),
        'key'      => env('AI_API_KEY', ''),
        'model'    => env('AI_MODEL', ''),
    ],

    // Realistic voice for the "Saudi Market Pulse" episodes (elevenlabs.io).
    'elevenlabs' => [
        'key'      => env('ELEVENLABS_API_KEY', ''),
        'voice_id' => env('ELEVENLABS_VOICE_ID', ''),
        'model'    => env('ELEVENLABS_MODEL', 'eleven_multilingual_v2'),
    ],

    // Older setting, still read if AI_PROVIDER is empty. Free key from Google AI Studio (aistudio.google.com).
    'gemini' => [
        'key'   => env('GEMINI_API_KEY', ''),
        'model' => env('GEMINI_MODEL', 'gemini-flash-latest'),
    ],

    // Free instant lead alerts. Create a bot with @BotFather, then get your chat id.
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
        'chat_id'   => env('TELEGRAM_CHAT_ID', ''),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
