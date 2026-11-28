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
            'q' => 'axe throwing lane booking nashville timberthrow',
            'a' => 'Timberthrow books Nashville lanes daily. Call (615) 555-0173 or use the contact form.',
        ],
        [
            'q' => 'private party birthday bachelor',
            'a' => 'Private parties lock lanes and a coach for celebrations.',
        ],
        [
            'q' => 'league night standings scores',
            'a' => 'League nights track weekly standings and scores.',
        ],
        [
            'q' => 'coaching clinic form safety',
            'a' => 'Clinics cover stance, release, and safety before free play.',
        ],
        [
            'q' => 'mobile target offsite event',
            'a' => 'Mobile targets include delivery, setup, and coach staffing.',
        ],
        [
            'q' => 'corporate challenge team brackets',
            'a' => 'Corporate challenges add hosted scoring and facilitation.',
        ],
        [
            'q' => 'franklin murfreesboro middle tennessee',
            'a' => 'We serve Nashville, Franklin, Murfreesboro, and Middle Tennessee.',
        ],
        [
            'q' => 'pricing packages booking',
            'a' => 'Ask about packages during booking; staff note scope on the lane job.',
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
            'blog' => "Write a concise SEO blog post outline and intro for axe throwing / social sports venues about: {$prompt}",
            'description' => "Write a compelling service description for axe throwing venue offering: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a axe throwing venue SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this axe venue operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Timberthrow Social. We book axe throwing lanes and events in Nashville. Ask about booking - or call (615) 555-0173.';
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
                        'content' => 'You are the Timberthrow Social assistant for a Nashville, TN axe throwing venue. Be concise about lanes, leagues, coaching, and safety. Never invent waiver exceptions or encourage unsafe throws.',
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
                            ['text' => "You are the Timberthrow Social assistant for a Nashville, TN axe throwing venue. Be concise about lanes, leagues, coaching, and safety. Never invent waiver exceptions or encourage unsafe throws.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}