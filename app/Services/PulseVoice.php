<?php

namespace App\Services;

use App\Models\MarketPulse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Records a "Saudi Market Pulse" episode with ElevenLabs and stores the MP3 on the public disk.
 * Used by the admin button and automatically (once per episode) when the episode has no recording yet.
 */
class PulseVoice
{
    public function __construct(private VoiceClient $voice) {}

    public function canRecord(?MarketPulse $ep): bool
    {
        return $ep !== null && ! $ep->audio_path && (string) $ep->script_ar !== '' && $this->voice->configured();
    }

    /** Schedules a recording after the current response, at most once every 15 minutes per episode. */
    public function recordLater(MarketPulse $ep): void
    {
        if (! $this->canRecord($ep) || ! Cache::store('file')->add('pulse-voice-'.$ep->id, 1, now()->addMinutes(15))) {
            return;
        }
        $id = $ep->id;
        dispatch(function () use ($id) {
            $fresh = MarketPulse::find($id);
            if ($fresh && ! $fresh->audio_path) {
                try {
                    app(PulseVoice::class)->record($fresh);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        })->afterResponse();
    }

    /** Records now; throws with a readable message if ElevenLabs refuses. */
    public function record(MarketPulse $ep): MarketPulse
    {
        $mp3 = $this->voice->speak((string) $ep->script_ar);
        $path = 'pulse/episode-'.$ep->episode_no.'-'.now()->format('YmdHis').'.mp3';
        Storage::disk('public')->put($path, $mp3);
        if ($ep->audio_path && $ep->audio_path !== $path) {
            Storage::disk('public')->delete($ep->audio_path);
        }
        $ep->update(['audio_path' => $path]);

        return $ep->fresh();
    }

    /** Drops the recording (e.g. after the script changed) so a new one is made. */
    public function forget(MarketPulse $ep): void
    {
        if ($ep->audio_path) {
            Storage::disk('public')->delete($ep->audio_path);
            $ep->update(['audio_path' => null]);
        }
        Cache::store('file')->forget('pulse-voice-'.$ep->id);
    }
}
