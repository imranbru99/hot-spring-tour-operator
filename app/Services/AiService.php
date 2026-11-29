<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'hot spring tour operator calistoga soak pool mineral napa',
            'a' => 'Thermkeel runs soak briefs, pool-match desks, mineral stacks, kit routing, transfer logistics, and trip-week support for Calistoga hot spring travelers.',
        ],
        [
            'q' => 'soak brief springs dates companions',
            'a' => 'Thermkeel stores pool windows and the first mineral hold with the brief.',
        ],
        [
            'q' => 'pool match desk arrival temperature notes',
            'a' => 'Match jobs publish arrival times and temperature notes.',
        ],
        [
            'q' => 'mineral stack soak weather backup',
            'a' => 'Mineral jobs store soak notes and weather backups.',
        ],
        [
            'q' => 'calistoga st helena yountville santa rosa service area',
            'a' => 'We serve Calistoga, Napa Valley, and U.S. hot spring tour corridors.',
        ],
        [
            'q' => 'cost price hot spring estimate',
            'a' => 'Fees depend on days and pool depth. Thermkeel quotes after the brief.',
        ],
        [
            'q' => 'whatsapp hot spring status',
            'a' => 'Message Thermkeel on WhatsApp or call (707) 555-3502 for tour status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a hot spring tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a hot spring tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a hot spring tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this hot spring tour operator operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Thermkeel Hot Spring Routes. We run Calistoga soak circuits and pool matches. Ask about planning - or call (707) 555-3502.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Thermkeel Hot Spring Routes assistant for a Calistoga, CA hot spring tour operator. Be concise about soaks, pools, and kit. Never invent water quality claims, medical benefits, or unsafe temperature advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Thermkeel Hot Spring Routes assistant for a Calistoga, CA hot spring tour operator. Be concise about soaks, pools, and kit. Never invent water quality claims, medical benefits, or unsafe temperature advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
