<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketPulse;
use App\Services\AiClient;
use App\Services\PulseVoice;
use App\Services\VoiceClient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarketPulseController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(MarketPulse::orderByDesc('week_end')->get());
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(MarketPulse::create($this->validated($request)), 201);
    }

    public function show(MarketPulse $marketPulse): JsonResponse
    {
        return response()->json($marketPulse);
    }

    public function update(Request $request, MarketPulse $marketPulse, PulseVoice $pulseVoice): JsonResponse
    {
        $data = $this->validated($request);
        $scriptChanged = array_key_exists('script_ar', $data) && $data['script_ar'] !== $marketPulse->script_ar;
        $marketPulse->update($data);

        // A changed Arabic script makes the old recording wrong: drop it and record the new one.
        if ($scriptChanged) {
            $pulseVoice->forget($marketPulse);
            $pulseVoice->recordLater($marketPulse->fresh());
        }

        return response()->json($marketPulse->fresh());
    }

    public function destroy(MarketPulse $marketPulse): JsonResponse
    {
        $marketPulse->delete();

        return response()->json(['ok' => true]);
    }

    /** Writes the episode script in Saudi dialect (and English) from the episode's own numbers only. */
    public function script(MarketPulse $marketPulse, AiClient $ai): JsonResponse
    {
        if (! $ai->configured()) {
            return response()->json(['message' => 'The AI key is not set. Run Setup-AI.bat first.'], 422);
        }

        $facts = json_encode([
            'week' => $marketPulse->week_start->format('j F Y').' – '.$marketPulse->week_end->format('j F Y'),
            'total_value_sar_bn' => $marketPulse->total_value_bn,
            'previous_week_value_sar_bn' => $marketPulse->prev_value_bn,
            'transactions_million' => $marketPulse->transactions_m,
            'previous_week_transactions_million' => $marketPulse->prev_transactions_m,
            'top_sectors' => $marketPulse->sectors,
            'biggest_moves' => $marketPulse->movers,
            'cities' => $marketPulse->cities,
            'note' => 'Saudi government salaries are paid on the 27th of each month.',
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $ar = $ai->generate(<<<'PROMPT'
اكتب نص حلقة بودكاست قصيرة اسمها «نبض السوق السعودي» باللهجة السعودية البيضاء، كأن مقدّم يكلّم أصحاب المشاريع.
القواعد:
- استخدم الأرقام الموجودة في البيانات فقط، ولا تخترع أي رقم أو سبب. احسب نسبة التغير ومتوسط الفاتورة من الأرقام المعطاة فقط.
- لا تقل إن سببًا مؤكدًا وراء أي تغير؛ إذا ذكرت تفسيرًا قل "غالبًا" أو "ممكن".
- الطول: 170 إلى 230 كلمة، فقرات قصيرة، بدون عناوين أو رموز.
- ابدأ بـ "هلا والله، معكم «نبض السوق السعودي»" واذكر تاريخ الأسبوع.
- اختم بخلاصة عملية لصاحب المشروع في جملتين، ثم: "المصدر: البنك المركزي السعودي، تقرير نقاط البيع الأسبوعي."
PROMPT, [['role' => 'user', 'content' => $facts]], 900);

        $en = $ai->generate(<<<'PROMPT'
Write a short podcast-style script called "Saudi Market Pulse" in clear English for business owners.
Use only the numbers given; do not invent any figure or cause, and hedge any explanation ("likely").
120 to 170 words, short paragraphs, no headings. End with a two-sentence takeaway and "Source: Saudi Central Bank (SAMA), weekly point-of-sale report."
PROMPT, [['role' => 'user', 'content' => $facts]], 700);

        if (! $ar && ! $en) {
            return response()->json(['message' => 'The AI service did not answer. Try again in a minute.'], 502);
        }

        $marketPulse->update(array_filter(['script_ar' => $ar, 'script_en' => $en]));

        return response()->json($marketPulse->fresh());
    }

    /** Turns the Arabic script into an MP3 with ElevenLabs and stores it on the public disk. */
    public function audio(MarketPulse $marketPulse, VoiceClient $voice, PulseVoice $pulseVoice): JsonResponse
    {
        if (! $voice->configured()) {
            return response()->json(['message' => 'ElevenLabs is not set up. Run Setup-AI.bat and add the ElevenLabs key and voice.'], 422);
        }
        if (! $marketPulse->script_ar) {
            return response()->json(['message' => 'Write the Arabic script first.'], 422);
        }

        try {
            return response()->json($pulseVoice->record($marketPulse));
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'ElevenLabs did not return audio. Check your credits and the voice ID.'], 502);
        }
    }

    /** Removes the stored MP3 so the site falls back to the browser voice. */
    public function removeAudio(MarketPulse $marketPulse): JsonResponse
    {
        if ($marketPulse->audio_path) {
            Storage::disk('public')->delete($marketPulse->audio_path);
            $marketPulse->update(['audio_path' => null]);
        }

        return response()->json($marketPulse->fresh());
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'episode_no' => 'required|integer|min:1',
            'week_start' => 'required|date',
            'week_end' => 'required|date|after_or_equal:week_start',
            'total_value_bn' => 'required|numeric|min:0',
            'prev_value_bn' => 'nullable|numeric|min:0',
            'transactions_m' => 'required|numeric|min:0',
            'prev_transactions_m' => 'nullable|numeric|min:0',
            'sectors' => 'nullable|array|max:12',
            'sectors.*.name_ar' => 'required|string|max:80',
            'sectors.*.name_en' => 'nullable|string|max:80',
            'sectors.*.value_bn' => 'required|numeric',
            'sectors.*.change_pct' => 'nullable|numeric',
            'movers' => 'nullable|array|max:8',
            'movers.*.name_ar' => 'required|string|max:80',
            'movers.*.name_en' => 'nullable|string|max:80',
            'movers.*.change_pct' => 'required|numeric',
            'cities' => 'nullable|array|max:10',
            'cities.*.name_ar' => 'required|string|max:80',
            'cities.*.name_en' => 'nullable|string|max:80',
            'cities.*.value_bn' => 'required|numeric',
            'cities.*.share_pct' => 'nullable|numeric',
            'script_ar' => 'nullable|string|max:6000',
            'script_en' => 'nullable|string|max:6000',
            'source_url' => 'nullable|url|max:500',
            'published' => 'boolean',
        ]);
    }
}
