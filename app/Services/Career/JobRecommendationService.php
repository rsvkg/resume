<?php

namespace App\Services\Career;

use App\Models\CareerPreference;
use App\Models\JobRecommendation;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class JobRecommendationService
{
    public const INDIAN_CITIES = [
        'Panchkula', 'Chandigarh', 'Mohali', 'Delhi NCR', 'Gurugram', 'Noida',
        'Bengaluru', 'Hyderabad', 'Pune', 'Mumbai', 'Jaipur', 'Lucknow', 'Remote (India)',
    ];

    public function fetchAndStore(User $user, CareerPreference $pref): array
    {
        $user->loadMissing('skills', 'portfolio');
        $queryRole = $pref->target_role ?: ($user->portfolio?->headline ?: 'Software Developer');
        $city = $pref->city ?: 'Bengaluru';
        $country = strtolower($pref->country ?: 'india') === 'india' ? 'in' : 'us';

        $userSkills = $user->skills->pluck('name')->map(fn ($s) => strtolower($s))->all();
        $cacheKey = 'jobs_' . md5("{$queryRole}|{$city}|{$country}|{$pref->work_mode}");

        $result = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($queryRole, $city, $country, $pref) {
            // 1. Adzuna Official API (if configured in .env)
            $adzunaId = config('services.jobs.adzuna_app_id');
            $adzunaKey = config('services.jobs.adzuna_app_key');
            if ($adzunaId && $adzunaKey) {
                $live = $this->fetchAdzuna($adzunaId, $adzunaKey, $country, $queryRole, $city);
                if ($live !== null) {
                    return ['status' => 'live', 'provider' => 'Adzuna API', 'jobs' => $live];
                }
            }

            // 2. JSearch RapidAPI (if configured in .env)
            $jsearchKey = config('services.jobs.jsearch_key');
            if ($jsearchKey) {
                $live = $this->fetchJSearch($jsearchKey, $queryRole, $city, $pref->country);
                if ($live !== null) {
                    return ['status' => 'live', 'provider' => 'JSearch API', 'jobs' => $live];
                }
            }

            // 3. Remotive Public Feed (official public remote jobs API, when remote/any)
            if (config('services.jobs.remotive_enabled', true) && in_array($pref->work_mode, ['remote', 'any'], true)) {
                $live = $this->fetchRemotive($queryRole);
                if ($live !== null) {
                    return ['status' => 'live', 'provider' => 'Remotive Public Feed', 'jobs' => $live];
                }
            }

            return ['status' => 'unavailable', 'provider' => null, 'jobs' => []];
        });

        $user->jobRecommendations()->delete();

        $stored = [];
        foreach ($result['jobs'] as $item) {
            $match = $this->computeMatch($item['title'] . ' ' . $item['description'], $item['location'], $userSkills, $city, $pref->work_mode);
            $stored[] = JobRecommendation::create([
                'user_id' => $user->id,
                'external_id' => $item['external_id'] ?? null,
                'title' => mb_substr($item['title'], 0, 175),
                'company' => mb_substr($item['company'] ?? 'Verified Employer', 0, 135),
                'location' => mb_substr($item['location'] ?? $city, 0, 135),
                'work_mode' => $item['work_mode'] ?? 'onsite',
                'salary_text' => $item['salary_text'] ?? null,
                'experience_required' => $item['experience_required'] ?? $pref->experience_level,
                'required_skills' => $item['skills'] ?? [],
                'description_summary' => mb_substr(strip_tags((string) ($item['description'] ?? '')), 0, 400),
                'posted_at' => $item['posted_at'] ?? null,
                'source_name' => $result['provider'],
                'apply_url' => $item['apply_url'] ?? null,
                'match_percentage' => $match,
                'is_live_api' => true,
            ]);
        }

        return [
            'status' => $result['status'],
            'provider' => $result['provider'],
            'count' => count($stored),
        ];
    }

    private function fetchAdzuna(string $appId, string $appKey, string $country, string $role, string $city): ?array
    {
        try {
            $res = Http::timeout(10)->get("https://api.adzuna.com/v1/api/jobs/{$country}/search/1", [
                'app_id' => $appId,
                'app_key' => $appKey,
                'what' => $role,
                'where' => $city,
                'results_per_page' => 12,
            ]);
            if (!$res->successful()) {
                return null;
            }
            return collect($res->json('results', []))->map(fn ($j) => [
                'external_id' => (string) ($j['id'] ?? ''),
                'title' => $j['title'] ?? 'Developer',
                'company' => $j['company']['display_name'] ?? 'Company',
                'location' => $j['location']['display_name'] ?? $city,
                'work_mode' => str_contains(strtolower($j['title'] ?? ''), 'remote') ? 'remote' : 'onsite',
                'salary_text' => isset($j['salary_min']) ? number_format((float) $j['salary_min']) . ' - ' . number_format((float) ($j['salary_max'] ?? $j['salary_min'])) : null,
                'description' => $j['description'] ?? '',
                'posted_at' => isset($j['created']) ? substr($j['created'], 0, 10) : null,
                'apply_url' => $j['redirect_url'] ?? null,
                'skills' => [],
            ])->all();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fetchJSearch(string $apiKey, string $role, string $city, string $country): ?array
    {
        try {
            $res = Http::withHeaders(['X-RapidAPI-Key' => $apiKey])
                ->timeout(10)
                ->get('https://jsearch.p.rapidapi.com/search', [
                    'query' => "{$role} in {$city}, {$country}",
                    'num_pages' => 1,
                ]);
            if (!$res->successful()) {
                return null;
            }
            return collect($res->json('data', []))->take(12)->map(fn ($j) => [
                'external_id' => (string) ($j['job_id'] ?? ''),
                'title' => $j['job_title'] ?? 'Developer',
                'company' => $j['employer_name'] ?? 'Company',
                'location' => trim(($j['job_city'] ?? '') . ', ' . ($j['job_country'] ?? ''), ', '),
                'work_mode' => !empty($j['job_is_remote']) ? 'remote' : 'onsite',
                'salary_text' => null,
                'description' => $j['job_description'] ?? '',
                'posted_at' => isset($j['job_posted_at_datetime_utc']) ? substr($j['job_posted_at_datetime_utc'], 0, 10) : null,
                'apply_url' => $j['job_apply_link'] ?? null,
                'skills' => $j['job_required_skills'] ?? [],
            ])->all();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fetchRemotive(string $role): ?array
    {
        try {
            $res = Http::timeout(8)->get('https://remotive.com/api/remote-jobs', [
                'search' => explode(' ', $role)[0] ?: 'developer',
                'limit' => 10,
            ]);
            if (!$res->successful()) {
                return null;
            }
            return collect($res->json('jobs', []))->take(10)->map(fn ($j) => [
                'external_id' => (string) ($j['id'] ?? ''),
                'title' => $j['title'] ?? 'Developer',
                'company' => $j['company_name'] ?? 'Remote Team',
                'location' => $j['candidate_required_location'] ?? 'Remote',
                'work_mode' => 'remote',
                'salary_text' => !empty($j['salary']) ? $j['salary'] : null,
                'description' => $j['description'] ?? '',
                'posted_at' => isset($j['publication_date']) ? substr($j['publication_date'], 0, 10) : null,
                'apply_url' => $j['url'] ?? null,
                'skills' => $j['tags'] ?? [],
            ])->all();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function computeMatch(string $text, string $jobLoc, array $userSkillsLower, string $prefCity, string $workMode): int
    {
        $lower = strtolower($text);
        $hits = 0;
        foreach ($userSkillsLower as $sk) {
            if ($sk && str_contains($lower, $sk)) {
                $hits++;
            }
        }
        $skillScore = count($userSkillsLower) > 0 ? min(75, (int) round(($hits / max(1, min(count($userSkillsLower), 6))) * 75)) : 45;
        $locBonus = (str_contains(strtolower($jobLoc), strtolower($prefCity)) || ($workMode === 'remote' && str_contains(strtolower($jobLoc), 'remote'))) ? 25 : 10;
        return min(99, max(25, $skillScore + $locBonus));
    }
}
