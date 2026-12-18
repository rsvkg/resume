<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            [
                'name' => 'iPortfolio Classic',
                'slug' => 'iportfolio-classic',
                'description' => 'Original fixed-sidebar portfolio design with hero typing, animated skill bars, timeline resume, and contact section.',
                'view_name' => 'themes.iportfolio-classic',
                'accent_color' => '#149ddd',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Minimal Light',
                'slug' => 'minimal-light',
                'description' => 'Clean Swiss-inspired light theme with sticky top navigation, crisp whitespace, and refined typography.',
                'view_name' => 'themes.minimal-light',
                'accent_color' => '#2563eb',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'Dark Developer',
                'slug' => 'dark-developer',
                'description' => 'GitHub/IDE-inspired dark mode with monospace accents, glowing skill meters, and code-centric layout.',
                'view_name' => 'themes.dark-developer',
                'accent_color' => '#22d3ee',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Creative Split',
                'slug' => 'creative-split',
                'description' => 'Asymmetric split-screen hero with bold editorial headings and vibrant project showcase.',
                'view_name' => 'themes.creative-split',
                'accent_color' => '#e11d48',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Modern Bento Card',
                'slug' => 'modern-card',
                'description' => 'Modular bento-grid cards with soft elevation, rounded surfaces, and structured skill/project tiles.',
                'view_name' => 'themes.modern-card',
                'accent_color' => '#6366f1',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Corporate Executive',
                'slug' => 'corporate-executive',
                'description' => 'Distinguished navy and gold executive resume layout tailored for leadership and consulting.',
                'view_name' => 'themes.corporate-executive',
                'accent_color' => '#0f766e',
                'is_active' => true,
                'is_premium' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Glassmorphic Neon',
                'slug' => 'glassmorphic-neon',
                'description' => 'Futuristic frosted-glass panels over a deep cosmic gradient with neon highlights.',
                'view_name' => 'themes.glassmorphic-neon',
                'accent_color' => '#a855f7',
                'is_active' => true,
                'is_premium' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Editorial Serif',
                'slug' => 'editorial-serif',
                'description' => 'Warm paper aesthetic with classic serif display headings and two-column magazine resume layout.',
                'view_name' => 'themes.editorial-serif',
                'accent_color' => '#b45309',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 8,
            ],
            [
                'name' => 'Modern Developer',
                'slug' => 'modern-developer',
                'description' => 'Dark navy background with lime green accents, terminal hero intro, skill badges, and project cards.',
                'view_name' => 'themes.modern-developer',
                'accent_color' => '#a6f36b',
                'is_active' => true,
                'is_premium' => false,
                'sort_order' => 9,
            ],
            [
                'name' => 'Executive Editorial',
                'slug' => 'executive-editorial',
                'description' => 'Ivory, beige, and terracotta editorial layout with classic serif typography and timeline resume.',
                'view_name' => 'themes.executive-editorial',
                'accent_color' => '#a45f42',
                'is_active' => true,
                'is_premium' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($themes as $theme) {
            Theme::updateOrCreate(['slug' => $theme['slug']], $theme);
        }

        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'price' => 0.00,
                'billing_cycle' => 'monthly',
                'max_projects' => 6,
                'max_skills' => 15,
                'custom_domain' => false,
                'premium_themes' => false,
                'features' => ['Public Portfolio URL', 'Standard Themes', 'Resume PDF Upload', 'Contact Inbox'],
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 9.99,
                'billing_cycle' => 'monthly',
                'max_projects' => 30,
                'max_skills' => 40,
                'custom_domain' => true,
                'premium_themes' => true,
                'features' => ['All 8+ Premium Themes', 'Custom Colors & Fonts', 'Unlimited Sections', 'Visitor Analytics'],
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'price' => 29.99,
                'billing_cycle' => 'monthly',
                'max_projects' => 100,
                'max_skills' => 100,
                'custom_domain' => true,
                'premium_themes' => true,
                'features' => ['Team Portfolios', 'Priority Support', 'Custom Branding', 'API Access'],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
