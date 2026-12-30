<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactSubmitted;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\MarketPulse;
use App\Models\Stat;
use App\Services\LeadNotifier;
use App\Services\ProposalDrafter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json(Stat::where('active', true)->orderBy('order')->get());
    }

    public function services(): JsonResponse
    {
        return response()->json(Service::where('active', true)->orderBy('order')->get());
    }

    public function projects(): JsonResponse
    {
        return response()->json(Project::where('active', true)->orderBy('order')->get());
    }

    public function clients(): JsonResponse
    {
        return response()->json(Client::where('active', true)->orderBy('order')->get());
    }

    /** Real client testimonials the owner added (and has permission to publish). */
    public function testimonials(): JsonResponse
    {
        return response()->json(
            Testimonial::where('active', true)->where('consent', true)->orderBy('order')
                ->get(['id', 'name', 'role', 'company', 'quote_ar', 'quote_en', 'photo_path', 'order'])
        );
    }

    /** Latest published "Saudi Market Pulse" episode (null if none yet). */
    public function marketPulse(): JsonResponse
    {
        $episode = MarketPulse::where('published', true)->orderByDesc('week_end')->first();

        // First visit after a new episode: record it with ElevenLabs in the background (once).
        if ($episode) {
            app(\App\Services\PulseVoice::class)->recordLater($episode);
        }

        return response()->json($episode);
    }

    public function contact(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'         => 'required|string|max:150',
            'organization' => 'nullable|string|max:200',
            'email'        => 'nullable|email|max:200',
            'service'      => 'nullable|string|max:200',
            'message'      => 'required|string|max:5000',
            'consent'      => 'nullable|boolean',
        ]);

        // Consent is required by the form (PDPL); it is not a column, so keep it out of the insert.
        unset($data['consent']);

        $message = ContactMessage::create($data);

        try {
            $recipient = env('NOTIFY_EMAIL', 'muhammadkordy98@gmail.com');
            Mail::to($recipient)->send(new ContactSubmitted($message));
        } catch (\Throwable $e) {
            report($e);
        }

        // After the visitor gets their answer: instant alert + AI proposal draft (both optional, both free).
        $lead = $data;
        $recipient = env('NOTIFY_EMAIL', 'muhammadkordy98@gmail.com');
        dispatch(function () use ($lead, $recipient) {
            $notifier = app(LeadNotifier::class);
            $notifier->send("New enquiry on your website\n\nName: {$lead['name']}\nCompany: ".($lead['organization'] ?? '-')
                ."\nEmail: ".($lead['email'] ?? '-')."\nService: ".($lead['service'] ?? '-')."\n\n".mb_substr($lead['message'], 0, 1500));

            if (($lead['name'] ?? '') === 'Lead Magnet Request') {
                return; // guide downloads need no proposal
            }

            try {
                $draft = app(ProposalDrafter::class)->draft($lead);
                if ($draft) {
                    $notifier->send("Draft reply for {$lead['name']} (edit before sending)\n\n".$draft);
                    Mail::raw($draft, function ($m) use ($recipient, $lead) {
                        $m->to($recipient)->subject('Draft proposal, '.$lead['name']);
                    });
                }
            } catch (\Throwable $e) {
                report($e);
            }
        })->afterResponse();

        return response()->json([
            'ok' => true,
            'message' => 'Thank you. Your enquiry has been received, Muhammad will respond shortly.',
            'id' => $message->id,
        ], 201);
    }
}
