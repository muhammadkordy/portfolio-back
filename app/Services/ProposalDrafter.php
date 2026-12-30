<?php

namespace App\Services;

/**
 * Drafts a first reply/proposal outline for a new enquiry so Muhammad can answer faster.
 * The draft is only sent to Muhammad (email + Telegram), never to the client.
 */
class ProposalDrafter
{
    public function __construct(private AiClient $ai) {}

    public function draft(array $lead): ?string
    {
        $system = <<<PROMPT
You help Muhammad Kordy, a market research and business intelligence consultant, reply to a new enquiry from his website.
Write a draft he will edit before sending. Use the same language the client used (Arabic or English).
Structure, plain text, no markdown headings:
1) A short, warm reply to the client (3-4 sentences) that restates their need.
2) "Proposed scope:" 4-6 bullet points of what a study would cover for this specific need.
3) "Questions to ask on the call:" 3-5 bullets.
4) "Data sources to check:" 2-4 bullets (for Saudi projects prefer SAMA, GASTAT and sector regulators).
Never write prices or timelines; Muhammad adds them himself. Never invent facts about the client.
PROMPT;

        $content = "Name: {$lead['name']}\nOrganization: ".($lead['organization'] ?? '-')."\nService: ".($lead['service'] ?? '-')."\nMessage:\n{$lead['message']}";

        return $this->ai->generate($system, [['role' => 'user', 'content' => $content]], 900);
    }
}
