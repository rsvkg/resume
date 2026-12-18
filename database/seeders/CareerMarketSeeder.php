<?php

namespace Database\Seeders;

use App\Models\CareerMarketSource;
use App\Models\JobMarketSnapshot;
use Illuminate\Database\Seeder;

class CareerMarketSeeder extends Seeder
{
    public function run(): void
    {
        $source = CareerMarketSource::updateOrCreate(
            ['name' => 'India Tech & Developer Benchmark Index'],
            [
                'provider_type' => 'industry-benchmark',
                'source_url' => 'https://survey.stackoverflow.co/',
                'methodology' => 'Aggregated role benchmarks from public developer surveys (Stack Overflow Developer Survey, NASSCOM India IT Outlook) and regional hiring band estimates. Forecasts are scenario-based estimates, not guaranteed outcomes.',
                'last_collected_at' => now()->startOfDay(),
                'is_active' => true,
            ]
        );

        $snapshots = [
            [
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'role_title' => 'Backend Engineer',
                'experience_level' => 'mid',
                'salary_min' => 800000,
                'salary_max' => 2400000,
                'demand_score' => 92,
                'remote_share_pct' => 38,
                'top_skills' => ['PHP', 'Laravel', 'PostgreSQL', 'Docker', 'Redis', 'REST API', 'AWS'],
                'emerging_skills' => ['Kubernetes', 'LLM Integration', 'System Design', 'OpenTelemetry'],
                'declining_skills' => ['Legacy jQuery-only SPAs', 'FTP manual deployments'],
                'forecast_6m' => ['outlook' => 'Steady hiring in SaaS & fintech', 'growth' => 'Moderate (+6% to +10% scenario)', 'automation_exposure' => 'Low-Medium (AI assists boilerplate; architecture remains human-led)'],
                'forecast_1y' => ['outlook' => 'Stronger demand for API + cloud-native backends', 'growth' => 'Positive', 'automation_exposure' => 'Low-Medium'],
                'forecast_3y' => ['outlook' => 'Shift toward distributed systems & AI-enabled workflows', 'growth' => 'High for cloud-skilled engineers', 'automation_exposure' => 'Medium for CRUD-only roles'],
                'forecast_5y' => ['outlook' => 'Platform engineering & applied AI integration become baseline', 'growth' => 'High with continuous upskilling', 'automation_exposure' => 'Medium'],
                'confidence_level' => 'Medium-High',
            ],
            [
                'city' => 'Chandigarh / Mohali / Panchkula',
                'state' => 'Punjab / Haryana',
                'role_title' => 'Laravel Developer',
                'experience_level' => 'mid',
                'salary_min' => 450000,
                'salary_max' => 1200000,
                'demand_score' => 84,
                'remote_share_pct' => 28,
                'top_skills' => ['PHP', 'Laravel', 'MySQL', 'JavaScript', 'Bootstrap', 'REST API', 'Git'],
                'emerging_skills' => ['Laravel Livewire', 'Docker', 'PHPUnit', 'Vue / React'],
                'declining_skills' => ['Unstructured procedural PHP'],
                'forecast_6m' => ['outlook' => 'Active hiring in Tricity IT Park & Mohali Phase 8B agencies', 'growth' => 'Steady', 'automation_exposure' => 'Low-Medium'],
                'forecast_1y' => ['outlook' => 'Full-stack Laravel + modern JS preferred over backend-only', 'growth' => 'Steady', 'automation_exposure' => 'Medium for basic templates'],
                'forecast_3y' => ['outlook' => 'API-first SaaS & automated testing expected', 'growth' => 'Moderate', 'automation_exposure' => 'Medium'],
                'forecast_5y' => ['outlook' => 'Transition toward cloud-deployed product engineering', 'growth' => 'Moderate-High with cloud skills', 'automation_exposure' => 'Medium'],
                'confidence_level' => 'Medium',
            ],
            [
                'city' => 'Delhi NCR / Gurugram / Noida',
                'state' => 'Delhi NCR',
                'role_title' => 'Full Stack Developer',
                'experience_level' => 'mid',
                'salary_min' => 700000,
                'salary_max' => 2000000,
                'demand_score' => 89,
                'remote_share_pct' => 35,
                'top_skills' => ['JavaScript', 'TypeScript', 'React', 'Laravel', 'Node.js', 'MySQL', 'Git'],
                'emerging_skills' => ['Next.js', 'Tailwind CSS', 'CI/CD', 'AI APIs'],
                'declining_skills' => ['Unresponsive fixed-width layouts'],
                'forecast_6m' => ['outlook' => 'High volume in e-commerce, D2C & enterprise IT', 'growth' => 'Moderate', 'automation_exposure' => 'Medium'],
                'forecast_1y' => ['outlook' => 'TypeScript + automated E2E testing increasingly standard', 'growth' => 'Positive', 'automation_exposure' => 'Medium'],
                'forecast_3y' => ['outlook' => 'Full-stack + AI copilot workflows', 'growth' => 'Positive', 'automation_exposure' => 'Medium'],
                'forecast_5y' => ['outlook' => 'Product-minded engineers with UX + backend depth', 'growth' => 'Positive', 'automation_exposure' => 'Medium'],
                'confidence_level' => 'Medium-High',
            ],
            [
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'role_title' => 'Cloud / DevOps Engineer',
                'experience_level' => 'mid',
                'salary_min' => 900000,
                'salary_max' => 2600000,
                'demand_score' => 88,
                'remote_share_pct' => 42,
                'top_skills' => ['Linux', 'Docker', 'Kubernetes', 'AWS', 'Terraform', 'CI/CD'],
                'emerging_skills' => ['GitOps (ArgoCD)', 'FinOps', 'Platform Engineering'],
                'declining_skills' => ['Manual server provisioning'],
                'forecast_6m' => ['outlook' => 'Strong demand from global SaaS GCCs in Pune', 'growth' => 'Positive', 'automation_exposure' => 'Low'],
                'forecast_1y' => ['outlook' => 'Kubernetes + IaC remains high priority', 'growth' => 'High', 'automation_exposure' => 'Low'],
                'forecast_3y' => ['outlook' => 'Internal Developer Platforms & AI ops', 'growth' => 'High', 'automation_exposure' => 'Low-Medium'],
                'forecast_5y' => ['outlook' => 'Cloud security & reliability engineering critical', 'growth' => 'High', 'automation_exposure' => 'Low-Medium'],
                'confidence_level' => 'Medium-High',
            ],
            [
                'city' => 'Hyderabad',
                'state' => 'Telangana',
                'role_title' => 'AI Application Developer',
                'experience_level' => 'mid',
                'salary_min' => 1000000,
                'salary_max' => 2800000,
                'demand_score' => 90,
                'remote_share_pct' => 45,
                'top_skills' => ['Python', 'REST API', 'Docker', 'PostgreSQL', 'LLM APIs', 'RAG'],
                'emerging_skills' => ['Agentic Workflows', 'Vector Search', 'Evaluation Pipelines'],
                'declining_skills' => ['Rule-only chatbots'],
                'forecast_6m' => ['outlook' => 'Rapid experimentation across enterprise GCCs', 'growth' => 'High', 'automation_exposure' => 'Low'],
                'forecast_1y' => ['outlook' => 'Production RAG & guardrails in demand', 'growth' => 'High', 'automation_exposure' => 'Low'],
                'forecast_3y' => ['outlook' => 'AI integration merges into standard backend roles', 'growth' => 'High', 'automation_exposure' => 'Low-Medium'],
                'forecast_5y' => ['outlook' => 'AI systems engineering & compliance', 'growth' => 'High', 'automation_exposure' => 'Low-Medium'],
                'confidence_level' => 'Medium',
            ],
            [
                'city' => 'Lucknow / Jaipur',
                'state' => 'UP / Rajasthan',
                'role_title' => 'PHP Technical Lead',
                'experience_level' => 'senior',
                'salary_min' => 1200000,
                'salary_max' => 2400000,
                'demand_score' => 76,
                'remote_share_pct' => 40,
                'top_skills' => ['PHP', 'Laravel', 'MySQL', 'System Design', 'AWS', 'Docker', 'Agile'],
                'emerging_skills' => ['Microservices', 'Automated QA', 'Security Auditing'],
                'declining_skills' => ['Monoliths without tests'],
                'forecast_6m' => ['outlook' => 'Growing tier-2 tech hubs & remote-first teams', 'growth' => 'Steady', 'automation_exposure' => 'Low'],
                'forecast_1y' => ['outlook' => 'Remote leadership roles expanding from tier-2 cities', 'growth' => 'Steady', 'automation_exposure' => 'Low'],
                'forecast_3y' => ['outlook' => 'Hybrid engineering leadership', 'growth' => 'Moderate', 'automation_exposure' => 'Low'],
                'forecast_5y' => ['outlook' => 'Architecture & AI-assisted team productivity', 'growth' => 'Moderate', 'automation_exposure' => 'Low'],
                'confidence_level' => 'Medium',
            ],
        ];

        foreach ($snapshots as $snap) {
            JobMarketSnapshot::updateOrCreate(
                ['city' => $snap['city'], 'role_title' => $snap['role_title']],
                array_merge($snap, [
                    'career_market_source_id' => $source->id,
                    'country' => 'India',
                    'industry' => 'Software & IT',
                    'salary_currency' => 'INR',
                    'collected_at' => now()->startOfDay(),
                ])
            );
        }
    }
}
