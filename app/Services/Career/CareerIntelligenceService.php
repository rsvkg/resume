<?php

namespace App\Services\Career;

use App\Models\CareerAnalysis;
use App\Models\CareerLearningRoadmap;
use App\Models\CareerRecommendation;
use App\Models\SkillGapAnalysis;
use App\Models\User;

class CareerIntelligenceService
{
    public const ROLE_TAXONOMY = [
        'Laravel Developer' => [
            'required' => ['PHP', 'Laravel', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'REST API', 'Git'],
            'experience' => '1–3 years',
            'progression' => 'Laravel Developer → Senior Laravel Developer → PHP Technical Lead',
            'salary_inr' => '₹4.5L – ₹12L',
            'difficulty' => 'Low',
            'resources' => ['Laracasts Official Path', 'Laravel Documentation', 'PHPUnit Testing Guide'],
            'outlook' => 'Steady demand across Indian SMEs, agencies, and SaaS startups.',
        ],
        'Senior Laravel Developer' => [
            'required' => ['PHP', 'Laravel', 'MySQL', 'Redis', 'Docker', 'PHPUnit', 'REST API', 'Git', 'System Design'],
            'experience' => '3–6 years',
            'progression' => 'Senior Laravel Developer → Backend Lead → Engineering Manager',
            'salary_inr' => '₹10L – ₹22L',
            'difficulty' => 'Medium',
            'resources' => ['Laravel Queues & Horizon', 'Redis Caching Patterns', 'Clean Architecture in PHP'],
            'outlook' => 'High demand for maintainable SaaS backends and API modernization.',
        ],
        'Backend Engineer' => [
            'required' => ['PHP', 'Laravel', 'MySQL', 'PostgreSQL', 'REST API', 'Docker', 'Redis', 'CI/CD', 'System Design', 'PHPUnit'],
            'experience' => '2–5 years',
            'progression' => 'Backend Engineer → Senior Backend Engineer → Staff / Principal Engineer',
            'salary_inr' => '₹8L – ₹24L',
            'difficulty' => 'Medium',
            'resources' => ['System Design Primer', 'PostgreSQL Performance Tuning', 'Docker & CI/CD Foundations'],
            'outlook' => 'Strong demand across fintech, ecommerce, and enterprise platforms.',
        ],
        'Full Stack Developer' => [
            'required' => ['JavaScript', 'TypeScript', 'React', 'HTML', 'CSS', 'PHP', 'Laravel', 'MySQL', 'REST API', 'Git'],
            'experience' => '2–5 years',
            'progression' => 'Full Stack Developer → Senior Full Stack → Tech Lead',
            'salary_inr' => '₹7L – ₹20L',
            'difficulty' => 'Medium',
            'resources' => ['React + TypeScript Docs', 'Laravel + Inertia.js', 'Modern CSS Grid & Flexbox'],
            'outlook' => 'Broadest hiring volume across startups and product teams.',
        ],
        'API Developer' => [
            'required' => ['PHP', 'Laravel', 'REST API', 'GraphQL', 'MySQL', 'PostgreSQL', 'Redis', 'Docker', 'PHPUnit'],
            'experience' => '2–4 years',
            'progression' => 'API Developer → Platform Backend Engineer → Solutions Architect',
            'salary_inr' => '₹7L – ₹18L',
            'difficulty' => 'Low-Medium',
            'resources' => ['OpenAPI / Swagger Spec', 'OAuth2 & Sanctum Security', 'API Rate Limiting & Caching'],
            'outlook' => 'Consistent growth driven by mobile/web integrations and microservices.',
        ],
        'PHP Technical Lead' => [
            'required' => ['PHP', 'Laravel', 'MySQL', 'System Design', 'Docker', 'CI/CD', 'AWS', 'PHPUnit', 'Agile'],
            'experience' => '5+ years',
            'progression' => 'PHP Technical Lead → Engineering Manager → VP Engineering',
            'salary_inr' => '₹16L – ₹32L',
            'difficulty' => 'High',
            'resources' => ['Designing Data-Intensive Applications', 'AWS Solutions Architect', 'Code Review & Mentoring'],
            'outlook' => 'Selective senior leadership opportunities in established web platforms.',
        ],
        'Cloud / DevOps Engineer' => [
            'required' => ['Linux', 'Docker', 'Kubernetes', 'AWS', 'CI/CD', 'Terraform', 'Git', 'Monitoring'],
            'experience' => '2–6 years',
            'progression' => 'DevOps Engineer → Senior SRE → Cloud Architect',
            'salary_inr' => '₹9L – ₹26L',
            'difficulty' => 'Medium-High',
            'resources' => ['AWS Cloud Practitioner & SAA', 'Docker & Kubernetes Hands-On', 'GitHub Actions CI/CD'],
            'outlook' => 'High growth across cloud migration and platform reliability teams.',
        ],
        'AI Application Developer' => [
            'required' => ['Python', 'REST API', 'JavaScript', 'Docker', 'PostgreSQL', 'System Design', 'LLM APIs', 'RAG'],
            'experience' => '1–4 years',
            'progression' => 'AI Application Developer → Applied AI Engineer → AI Architect',
            'salary_inr' => '₹10L – ₹28L',
            'difficulty' => 'Medium-High',
            'resources' => ['Python for Backend Devs', 'Prompt Engineering & Tool Calling', 'Vector Databases & RAG'],
            'outlook' => 'Fast-growing emerging track for integrating LLMs into existing web products.',
        ],
    ];

    public function generateRecommendations(User $user, ?CareerAnalysis $analysis = null): array
    {
        $userSkills = $this->userSkillSet($user, $analysis);
        $user->careerRecommendations()->delete();

        $results = [];
        foreach (self::ROLE_TAXONOMY as $roleTitle => $spec) {
            $required = $spec['required'];
            $matched = [];
            $missing = [];

            foreach ($required as $req) {
                if ($this->hasSkill($userSkills, $req)) {
                    $matched[] = $req;
                } else {
                    $missing[] = $req;
                }
            }

            $readiness = count($required) > 0 ? (int) round((count($matched) / count($required)) * 100) : 0;

            // Do not recommend completely unrelated roles (require >= 20% skill overlap or explicit target role)
            $isTarget = strcasecmp((string) ($user->careerPreference?->target_role ?? ''), $roleTitle) === 0;
            if ($readiness < 20 && !$isTarget) {
                continue;
            }

            $reason = count($matched) > 0
                ? 'Matches ' . count($matched) . ' of ' . count($required) . ' core skills: ' . implode(', ', array_slice($matched, 0, 5)) . '.'
                : 'Selected as target transition role; build foundational skills below.';

            $rec = CareerRecommendation::create([
                'user_id' => $user->id,
                'career_analysis_id' => $analysis?->id,
                'role_title' => $roleTitle,
                'match_reason' => $reason,
                'required_skills' => $required,
                'matched_skills' => $matched,
                'missing_skills' => $missing,
                'readiness_percentage' => $readiness,
                'experience_required' => $spec['experience'],
                'career_progression' => $spec['progression'],
                'learning_resources' => $spec['resources'],
                'outlook_summary' => $spec['outlook'],
            ]);
            $results[] = $rec;
        }

        usort($results, fn ($a, $b) => $b->readiness_percentage <=> $a->readiness_percentage);

        return $results;
    }

    public function analyzeSkillGap(User $user, string $targetRole, ?CareerAnalysis $analysis = null): SkillGapAnalysis
    {
        $spec = self::ROLE_TAXONOMY[$targetRole] ?? self::ROLE_TAXONOMY['Backend Engineer'];
        $user->loadMissing('skills');
        $skillPercents = [];
        foreach ($user->skills as $s) {
            $skillPercents[strtolower($s->name)] = (int) $s->percentage;
        }
        if ($analysis?->result?->technical_skills) {
            foreach ($analysis->result->technical_skills as $ts) {
                $k = strtolower($ts);
                $skillPercents[$k] = $skillPercents[$k] ?? 70;
            }
        }

        $mastered = [];
        $improving = [];
        $missing = [];
        $priorityMap = [];

        foreach ($spec['required'] as $idx => $req) {
            $pct = $this->findSkillPercent($skillPercents, $req);
            if ($pct === null) {
                $missing[] = $req;
                $priorityMap[$req] = $idx < 5 ? 'High' : 'Medium';
            } elseif ($pct < 75) {
                $improving[] = "{$req} ({$pct}%)";
                $priorityMap[$req] = 'Medium';
            } else {
                $mastered[] = "{$req} ({$pct}%)";
            }
        }

        $estimatedHours = count($missing) * 24 + count($improving) * 10;

        $gap = SkillGapAnalysis::create([
            'user_id' => $user->id,
            'target_role' => $targetRole,
            'mastered_skills' => $mastered,
            'improving_skills' => $improving,
            'missing_skills' => $missing,
            'priority_map' => $priorityMap,
            'estimated_hours' => $estimatedHours,
        ]);

        $this->generateLearningRoadmaps($user, $targetRole, $missing, $spec['resources']);

        return $gap;
    }

    public function generateLearningRoadmaps(User $user, string $targetRole, array $missingSkills, array $resources): void
    {
        $user->learningRoadmaps()->where('target_role', $targetRole)->delete();

        $chunks = [
            30 => array_slice($missingSkills, 0, 2) ?: ['Deepen core framework internals & clean code'],
            60 => array_slice($missingSkills, 2, 2) ?: ['Automated testing (PHPUnit/Cypress) & API security'],
            90 => array_slice($missingSkills, 4, 2) ?: ['Docker containerization, caching & CI/CD pipelines'],
            180 => ['System design case studies, production monitoring & portfolio capstone project'],
        ];

        foreach ($chunks as $days => $focus) {
            CareerLearningRoadmap::create([
                'user_id' => $user->id,
                'target_role' => $targetRole,
                'horizon_days' => $days,
                'milestones' => array_map(fn ($item) => "Complete hands-on module & mini-project for: {$item}", $focus),
                'resources' => $resources,
            ]);
        }
    }

    public function compareRoles(User $user, array $roles, ?CareerAnalysis $analysis = null): array
    {
        $userSkills = $this->userSkillSet($user, $analysis);
        $comparison = [];

        foreach (array_slice($roles, 0, 3) as $role) {
            $spec = self::ROLE_TAXONOMY[$role] ?? null;
            if (!$spec) {
                continue;
            }
            $matched = array_values(array_filter($spec['required'], fn ($r) => $this->hasSkill($userSkills, $r)));
            $missing = array_values(array_diff($spec['required'], $matched));
            $pct = count($spec['required']) > 0 ? (int) round((count($matched) / count($spec['required'])) * 100) : 0;

            $comparison[] = [
                'role' => $role,
                'compatibility' => $pct,
                'matched_skills' => $matched,
                'missing_skills' => $missing,
                'salary_inr' => $spec['salary_inr'],
                'experience' => $spec['experience'],
                'difficulty' => $spec['difficulty'],
                'transition_weeks' => max(2, count($missing) * 3),
                'outlook' => $spec['outlook'],
            ];
        }

        return $comparison;
    }

    private function userSkillSet(User $user, ?CareerAnalysis $analysis): array
    {
        $user->loadMissing('skills');
        $list = $user->skills->pluck('name')->all();
        if ($analysis?->result?->technical_skills) {
            $list = array_merge($list, $analysis->result->technical_skills);
        }
        return array_values(array_unique(array_map('strtolower', $list)));
    }

    private function hasSkill(array $userSkillsLower, string $required): bool
    {
        $req = strtolower($required);
        foreach ($userSkillsLower as $s) {
            if ($s === $req || str_contains($s, $req) || str_contains($req, $s)) {
                return true;
            }
        }
        return false;
    }

    private function findSkillPercent(array $skillPercents, string $required): ?int
    {
        $req = strtolower($required);
        foreach ($skillPercents as $name => $pct) {
            if ($name === $req || str_contains($name, $req) || str_contains($req, $name)) {
                return $pct;
            }
        }
        return null;
    }
}
