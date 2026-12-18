<?php

namespace App\Services\Career;

use App\Models\CareerAnalysis;
use App\Models\ResumeAnalysisResult;
use App\Models\User;

class ResumeAnalyzerService
{
    private const KNOWN_TECH_SKILLS = [
        'PHP', 'Laravel', 'MySQL', 'PostgreSQL', 'JavaScript', 'TypeScript', 'React',
        'Vue', 'Next.js', 'Node.js', 'HTML', 'CSS', 'Bootstrap', 'Tailwind', 'Materialize',
        'jQuery', 'Ajax', 'REST API', 'GraphQL', 'Docker', 'Kubernetes', 'AWS', 'Git',
        'GitHub', 'Redis', 'CI/CD', 'Linux', 'Python', 'Cypress', 'PHPUnit', 'System Design',
    ];

    private const KNOWN_SOFT_SKILLS = [
        'Communication', 'Teamwork', 'Problem Solving', 'Agile', 'Scrum', 'Leadership',
        'Time Management', 'Debugging', 'Troubleshooting', 'Mentoring',
    ];

    public function analyze(
        User $user,
        string $rawText,
        string $sourceType,
        ?int $resumeId = null,
        ?string $sourceFilename = null,
        ?string $targetRole = null,
        string $providerUsed = 'local-heuristic'
    ): CareerAnalysis {
        $user->loadMissing(['portfolio', 'skills', 'experiences', 'educations', 'projects', 'certifications', 'awards']);
        $p = $user->portfolio;
        $lower = strtolower($rawText);

        // Extract contacts
        preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $rawText, $emailMatch);
        preg_match('/\+?\d[\d\s\-]{7,15}\d/', $rawText, $phoneMatch);

        $techSkills = [];
        foreach (self::KNOWN_TECH_SKILLS as $skill) {
            if (str_contains($lower, strtolower($skill))) {
                $techSkills[] = $skill;
            }
        }
        foreach ($user->skills as $s) {
            if (!in_array($s->name, $techSkills, true) && $sourceType === 'profile') {
                $techSkills[] = $s->name;
            }
        }

        $softSkills = [];
        foreach (self::KNOWN_SOFT_SKILLS as $soft) {
            if (str_contains($lower, strtolower($soft))) {
                $softSkills[] = $soft;
            }
        }

        // Estimate experience years only from explicit mentions or user's actual experience records
        $expYears = 0.0;
        if (preg_match('/(\d+(?:\.\d+)?)\s*\+?\s*years?/i', $rawText, $ym)) {
            $expYears = min((float) $ym[1], 40.0);
        } elseif ($user->experiences->isNotEmpty()) {
            $expYears = round($user->experiences->count() * 1.0, 1);
        }

        $roles = $user->experiences->map(fn ($e) => "{$e->role} ({$e->company})")->values()->all();
        $edus = $user->educations->map(fn ($e) => "{$e->degree} — {$e->institution}")->values()->all();
        $certs = $user->certifications->map(fn ($c) => "{$c->title} ({$c->issuer})")->values()->all();
        $projs = $user->projects->map(fn ($pr) => $pr->title)->values()->all();
        $awards = $user->awards->map(fn ($a) => $a->title)->values()->all();

        $summary = $p?->resume_summary ?: $p?->short_bio;
        if (!$summary && preg_match('/Summary:\s*(.+)/i', $rawText, $sm)) {
            $summary = trim($sm[1]);
        }

        // Compute 10 ATS category scores (0-100)
        $targetRole = $targetRole ?: ($p?->headline ?: 'Software Developer');
        $roleKeywords = $this->keywordsForRole($targetRole);
        $matchedKw = array_values(array_filter($roleKeywords, fn ($kw) => str_contains($lower, strtolower($kw))));
        $missingKw = array_values(array_diff($roleKeywords, $matchedKw));

        $hasEmail = !empty($emailMatch[0]) || !empty($p?->email);
        $hasPhone = !empty($phoneMatch[0]) || !empty($p?->phone);
        $hasCity = !empty($p?->city);

        $scores = [
            'resume_structure' => strlen($rawText) > 350 ? 85 : (strlen($rawText) > 120 ? 60 : 35),
            'professional_summary' => $summary && strlen($summary) >= 60 ? 88 : ($summary ? 55 : 20),
            'technical_skills' => min(100, count($techSkills) * 10),
            'experience_relevance' => $user->experiences->isNotEmpty() || $expYears > 0 ? min(95, 55 + count($roles) * 15) : 30,
            'education' => $user->educations->isNotEmpty() || str_contains($lower, 'b.tech') || str_contains($lower, 'bachelor') ? 90 : 40,
            'project_quality' => min(95, 35 + count($projs) * 20),
            'keywords' => count($roleKeywords) > 0 ? (int) round((count($matchedKw) / count($roleKeywords)) * 100) : 70,
            'formatting_readability' => strlen($rawText) >= 250 && strlen($rawText) <= 12000 ? 86 : 60,
            'contact_information' => ($hasEmail ? 40 : 0) + ($hasPhone ? 35 : 0) + ($hasCity ? 25 : 0),
            'role_specific_relevance' => str_contains($lower, strtolower(explode(' ', $targetRole)[0])) ? 85 : 55,
        ];

        $overallAts = (int) round(array_sum($scores) / count($scores));

        $weakSections = [];
        $recommendations = [];
        $beforeAfter = [];

        if ($scores['professional_summary'] < 75) {
            $weakSections[] = 'Professional Summary';
            $recommendations[] = 'Write a 2–3 sentence summary highlighting years of experience, core stack, and measurable impact.';
            $beforeAfter[] = [
                'before' => 'Software developer looking for opportunities.',
                'after' => "Backend {$targetRole} with {$expYears}+ years building scalable REST APIs, optimizing SQL queries, and delivering production web apps.",
            ];
        }
        if (count($missingKw) > 0) {
            $weakSections[] = 'Role Keywords';
            $recommendations[] = 'Incorporate relevant missing keywords naturally into projects and experience: ' . implode(', ', array_slice($missingKw, 0, 5)) . '.';
        }
        if ($scores['project_quality'] < 70) {
            $weakSections[] = 'Projects';
            $recommendations[] = 'Add 2–3 portfolio projects with technologies used and concrete outcomes.';
        }
        if (!preg_match('/\d+%/', $rawText)) {
            $recommendations[] = 'Quantify achievements in work experience bullets (e.g., "Reduced API response time by 35%").';
            $beforeAfter[] = [
                'before' => 'Developed ecommerce project and REST APIs.',
                'after' => 'Engineered Laravel REST APIs for a multi-vendor ecommerce platform, improving checkout latency by 30%.',
            ];
        }

        $analysis = CareerAnalysis::create([
            'user_id' => $user->id,
            'source_type' => $sourceType,
            'resume_id' => $resumeId,
            'source_filename' => $sourceFilename,
            'target_role' => $targetRole,
            'ats_score' => $overallAts,
            'category_scores' => $scores,
            'missing_keywords' => $missingKw,
            'weak_sections' => $weakSections,
            'recommendations' => $recommendations,
            'before_after_tips' => $beforeAfter,
            'ai_provider_used' => $providerUsed,
            'raw_text_hash' => hash('sha256', $rawText),
        ]);

        ResumeAnalysisResult::create([
            'career_analysis_id' => $analysis->id,
            'user_id' => $user->id,
            'extracted_name' => $p?->full_name ?: $user->name,
            'extracted_contacts' => [
                'email' => $emailMatch[0] ?? $p?->email,
                'phone' => $phoneMatch[0] ?? $p?->phone,
                'city' => $p?->city,
                'website' => $p?->website,
            ],
            'extracted_summary' => $summary,
            'total_experience_years' => $expYears,
            'job_roles' => $roles,
            'technical_skills' => $techSkills,
            'soft_skills' => $softSkills,
            'education' => $edus,
            'certifications' => $certs,
            'projects' => $projs,
            'achievements' => $awards,
            'industries' => [$user->careerPreference?->preferred_industry ?: 'Software & IT'],
            'raw_text' => mb_substr($rawText, 0, 20000),
        ]);

        return $analysis->load('result');
    }

    private function keywordsForRole(string $role): array
    {
        $r = strtolower($role);
        if (str_contains($r, 'laravel') || str_contains($r, 'php')) {
            return ['PHP', 'Laravel', 'MySQL', 'REST API', 'JavaScript', 'Git', 'Docker', 'PHPUnit', 'Redis'];
        }
        if (str_contains($r, 'devops') || str_contains($r, 'cloud')) {
            return ['Docker', 'Kubernetes', 'AWS', 'Terraform', 'CI/CD', 'Linux', 'Git', 'Monitoring'];
        }
        if (str_contains($r, 'frontend') || str_contains($r, 'ui')) {
            return ['JavaScript', 'TypeScript', 'React', 'HTML', 'CSS', 'Bootstrap', 'Tailwind', 'Git'];
        }
        return ['JavaScript', 'SQL', 'Git', 'REST API', 'Testing', 'Docker', 'System Design'];
    }
}
