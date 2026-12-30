<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * ElevenLabs text-to-speech for the "Saudi Market Pulse" episodes.
 * Set ELEVENLABS_API_KEY and ELEVENLABS_VOICE_ID (pick an Arabic voice in ElevenLabs' Voice Library).
 * Note: ElevenLabs' free plan is non-commercial and needs attribution; the Starter plan adds a commercial licence.
 */
class VoiceClient
{
    public function configured(): bool
    {
        return (string) config('services.elevenlabs.key') !== '' && (string) config('services.elevenlabs.voice_id') !== '';
    }

    /** Returns MP3 bytes, or throws with a readable message. */
    public function speak(string $text): string
    {
        $voice = config('services.elevenlabs.voice_id');
        $response = Http::timeout(120)
            ->withHeaders(['xi-api-key' => config('services.elevenlabs.key'), 'Accept' => 'audio/mpeg'])
            ->post("https://api.elevenlabs.io/v1/text-to-speech/{$voice}?output_format=mp3_44100_128", [
                'text' => $text,
                'model_id' => config('services.elevenlabs.model', 'eleven_multilingual_v2'),
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('ElevenLabs error '.$response->status().': '.mb_substr($response->body(), 0, 300));
        }

        return $response->body();
    }
}
