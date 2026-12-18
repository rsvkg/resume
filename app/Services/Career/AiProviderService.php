<?php

namespace App\Services\Career;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class AiProviderService
{
    public function activeProvider(bool $consentGiven): string
    {
        $configured = config('services.ai.provider', 'local');
        if (!$consentGiven) {
            return 'local-heuristic';
        }
        if ($configured === 'openai' && config('services.ai.openai_key')) {
            return 'openai';
        }
        if ($configured === 'gemini' && config('services.ai.gemini_key')) {
            return 'gemini';
        }
        return 'local-heuristic';
    }

    public function askAssistant(User $user, string $question, array $context, bool $consentGiven): array
    {
        $provider = $this->activeProvider($consentGiven);

        if ($provider === 'openai') {
            $reply = $this->callOpenAi($question, $context);
            if ($reply !== null) {
                return ['provider' => 'openai', 'answer' => $reply];
            }
        }

        if ($provider === 'gemini') {
            $reply = $this->callGemini($question, $context);
            if ($reply !== null) {
                return ['provider' => 'gemini', 'answer' => $reply];
            }
        }

        return [
            'provider' => 'local-assistant',
            'answer' => $this->localAssistantAnswer($user, $question, $context),
        ];
    }

    private function callOpenAi(string $question, array $context): ?string
    {
        try {
            $res = Http::withToken((string) config('services.ai.openai_key'))
                ->timeout(15)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => config('services.ai.openai_model', 'gpt-4o-mini'),
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are PortfolioHub AI Career Assistant. Answer concisely using ONLY the provided user profile context. Never invent qualifications or fake jobs.'],
                        ['role' => 'user', 'content' => "Context: " . json_encode($context) . "\n\nQuestion: {$question}"],
                    ],
                    'temperature' => 0.3,
                ]);
            return $res->successful() ? ($res->json('choices.0.message.content') ?: null) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function callGemini(string $question, array $context): ?string
    {
        try {
            $model = config('services.ai.gemini_model', 'gemini-2.0-flash');
            $key = config('services.ai.gemini_key');
            $res = Http::timeout(15)->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [[
                    'parts' => [[
                        'text' => "You are PortfolioHub AI Career Assistant. Answer concisely using ONLY this user context:\n" . json_encode($context) . "\n\nQuestion: {$question}",
                    ]],
                ]],
            ]);
            return $res->successful() ? ($res->json('candidates.0.content.parts.0.text') ?: null) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function localAssistantAnswer(User $user, string $question, array $context): string
    {
        $q = strtolower($question);
        $skills = $context['skills'] ?? [];
        $ats = $context['ats_score'] ?? null;
        $topRoles = $context['top_roles'] ?? [];
        $missing = $context['missing_skills'] ?? [];
        $city = $context['preferred_city'] ?: 'Bengaluru, Pune, Delhi NCR, Chandigarh';

        $lines = ["Based on your PortfolioHub profile ({$user->name}):"];

        if (str_contains($q, 'skill') || str_contains($q, 'learn') || str_contains($q, 'ai') || str_contains($q, 'backend')) {
            $lines[] = '• Your current verified skills: ' . ($skills ? implode(', ', array_slice($skills, 0, 10)) : 'none added yet') . '.';
            if ($missing) {
                $lines[] = '• High-impact skills to learn next: ' . implode(', ', array_slice($missing, 0, 6)) . '.';
            }
            $lines[] = '• Follow your 30/60/90/180-day Learning Roadmap tab to close these gaps step-by-step.';
        } elseif (str_contains($q, 'salary') || str_contains($q, 'senior')) {
            $lines[] = '• Your estimated ATS compatibility score is ' . ($ats !== null ? "{$ats}/100" : 'not yet analyzed (run CV Analyzer first)') . '.';
            $lines[] = '• To target senior roles and higher compensation, quantify impact in work experience bullets, add automated testing (PHPUnit/Cypress), Docker/CI-CD, and system design.';
        } elseif (str_contains($q, 'city') || str_contains($q, 'cities') || str_contains($q, 'location')) {
            $lines[] = "• Preferred location: {$city}.";
            $lines[] = '• Major Indian software hiring hubs in our market dataset include Bengaluru, Pune, Delhi NCR (Gurugram/Noida), Hyderabad, and Chandigarh/Mohali/Panchkula.';
        } else {
            if ($topRoles) {
                $lines[] = '• Best-aligned career roles: ' . implode(', ', array_slice($topRoles, 0, 4)) . '.';
            }
            if ($missing) {
                $lines[] = '• Priority skill gaps to address: ' . implode(', ', array_slice($missing, 0, 5)) . '.';
            }
            $lines[] = '• Estimated ATS compatibility score: ' . ($ats !== null ? "{$ats}/100" : 'Run CV Analyzer to compute') . '.';
        }

        return implode("\n", $lines);
    }
}
