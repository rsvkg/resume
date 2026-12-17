<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\SubscriptionPlan;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $proPlan = SubscriptionPlan::where('slug', 'pro')->first();
        $freePlan = SubscriptionPlan::where('slug', 'free')->first();

        $classicTheme = Theme::where('slug', 'iportfolio-classic')->first();
        $darkTheme = Theme::where('slug', 'dark-developer')->first();
        $cardTheme = Theme::where('slug', 'modern-card')->first();

        // 1. Admin Account
        $admin = User::updateOrCreate(
            ['email' => 'admin@portfoliohub.test'],
            [
                'name' => 'Platform Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
                'plan_id' => $proPlan?->id,
                'selected_theme_id' => $classicTheme?->id,
            ]
        );

        // 2. Vikash Gupta (Exact data from original static index.html)
        $vikash = User::updateOrCreate(
            ['username' => 'vikash'],
            [
                'name' => 'Vikash Gupta',
                'email' => 'rsvkg143@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
                'plan_id' => $proPlan?->id,
                'selected_theme_id' => $classicTheme?->id,
            ]
        );

        $vikash->portfolio()->updateOrCreate(
            ['user_id' => $vikash->id],
            [
                'full_name' => 'Vikash Gupta',
                'headline' => 'Laravel Developer',
                'typed_titles' => 'Laravel Developer, PHP Backend Engineer, Full Stack Developer',
                'short_bio' => 'Experienced Backend Laravel developer with 3+ years of experience in programming to deliver immersive and engaging user experiences through efficient website development, proactive feature optimization and continuous debugging. Skilled in Laravel, JavaScript, PHP, MySQL, Bootstrap, HTML 5, CSS 3.',
                'about_title' => 'Software Developer.',
                'about_subtitle' => '1+ years of experience in Laravel Framework, with multiple projects.',
                'about_description' => 'A punctual and motivated individual who is able to work in a busy environment and produce high standards of work. I am an excellent team worker and am able to take instructions from all levels and build up good working relationships with all colleagues. I am flexible, reliable and possess excellent time keeping skills.',
                'resume_summary' => 'Energetic software developer with 3+ years of experience in technical troubleshooting and problem-solving business issues. Hardworking, educated, and willing to go the extra mile to complete any task. Experienced in working Agile environment with Scrum framework.',
                'birthday' => '05 Jul 2002',
                'age' => '21',
                'degree' => 'B.Tech',
                'phone' => '+91 8953313162',
                'email' => 'rsvkg143@gmail.com',
                'website' => 'rsvkg.github.io/resume/',
                'city' => 'Prayagraj, Uttar Pradesh',
                'address' => 'Prayagraj, Uttar Pradesh',
                'map_embed_url' => 'https://maps.google.com/maps?q=Prayagraj,Uttar%20Pradesh&t=&z=10&ie=UTF8&iwloc=&output=embed',
                'profile_image' => 'assets/img/IMG_20220825_202454_1.jpg',
                'hero_image' => 'assets/img/IMG_20210110_091702.png',
                'primary_color' => '#149ddd',
                'secondary_color' => '#173b6c',
                'font_family' => 'Open Sans',
                'is_published' => true,
                'views_count' => 124,
                'show_facts' => true,
                'show_portfolio' => true,
                'show_services' => true,
                'show_certifications' => true,
                'show_awards' => true,
                'show_testimonials' => true,
                'show_contact_form' => true,
            ]
        );

        if ($vikash->skills()->count() === 0) {
            $vikashSkills = [
                ['name' => 'Laravel', 'percentage' => 85, 'category' => 'Backend', 'sort_order' => 1],
                ['name' => 'JavaScript', 'percentage' => 90, 'category' => 'Frontend', 'sort_order' => 2],
                ['name' => 'Materialize', 'percentage' => 80, 'category' => 'Frontend', 'sort_order' => 3],
                ['name' => 'Ajax', 'percentage' => 80, 'category' => 'Frontend', 'sort_order' => 4],
                ['name' => 'HTML', 'percentage' => 85, 'category' => 'Frontend', 'sort_order' => 5],
                ['name' => 'PHP', 'percentage' => 85, 'category' => 'Backend', 'sort_order' => 6],
                ['name' => 'Bootstrap', 'percentage' => 80, 'category' => 'Frontend', 'sort_order' => 7],
                ['name' => 'MySQL', 'percentage' => 80, 'category' => 'Database', 'sort_order' => 8],
                ['name' => 'jQuery', 'percentage' => 80, 'category' => 'Frontend', 'sort_order' => 9],
                ['name' => 'CSS', 'percentage' => 70, 'category' => 'Frontend', 'sort_order' => 10],
            ];
            $vikash->skills()->createMany($vikashSkills);

            $vikash->educations()->createMany([
                [
                    'degree' => "BACHELOR'S OF TECHNOLOGY",
                    'institution' => 'BBS College of Engineering and Technology, Gaddopur, Phaphamau, Prayagraj',
                    'start_year' => '2017',
                    'end_year' => '2021',
                    'description' => 'Completed my graduation in Computer Science and Engineering with multiple projects during college days which were used by college and students.',
                    'sort_order' => 1,
                ],
                [
                    'degree' => 'Intermediate',
                    'institution' => 'B. N. YADAV INTER COLLEGE BAJAHA MIRZAPUR',
                    'start_year' => '2015',
                    'end_year' => '2017',
                    'grade' => '56%',
                    'description' => 'Completed my Intermediate Education from MIRZAPUR with Physics, Chemistry and Mathematics subjects with an aggregate of 56%.',
                    'sort_order' => 2,
                ],
                [
                    'degree' => 'MATRICULATION (HIGH SCHOOL)',
                    'institution' => 'Chamela Devi Inter College, Bhatewara, Mirzapur',
                    'start_year' => '2014',
                    'end_year' => '2015',
                    'grade' => '78%',
                    'description' => 'Completed my High School Education from Mirzapur with Science, Mathematics and Physics subjects with an aggregate of 78%.',
                    'sort_order' => 3,
                ],
            ]);

            $vikash->experiences()->createMany([
                [
                    'role' => 'Laravel Developer',
                    'company' => 'LPS Web Technology',
                    'location' => 'Prayagraj, Uttar Pradesh',
                    'start_date' => 'Nov 2022',
                    'end_date' => 'Mar 2023',
                    'description' => "Developed ecommerce Project.\nBuild frontend from scratch (Materialize, Bootstrap, HTML, CSS).\nBuild Backend from scratch and create REST API (Laravel | MySQL).\nExperience with VSCode, Git, GitHub, Notepad++.\nKnowledge of cross-browser compatibilities and responsiveness.",
                    'skills_used' => 'Laravel, JavaScript, Ajax, jQuery, MySQL, CSS, HTML',
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Executive – PHP',
                    'company' => 'Augurs Technology Pvt. Ltd',
                    'location' => 'Lucknow, Uttar Pradesh',
                    'start_date' => 'Mar 2022',
                    'end_date' => 'Nov 2022',
                    'description' => "Developed B2B Project.\nDeveloped projects with incremental process, Unit testing, Use Cases and End-to-End testing.\nWrote automated Cypress testing scripts.",
                    'skills_used' => 'Laravel, PHP, JavaScript, MySQL, Bootstrap, CSS, HTML',
                    'sort_order' => 2,
                ],
            ]);

            $vikash->socialLinks()->createMany([
                ['platform' => 'linkedin', 'url' => 'https://www.linkedin.com/in/rsvkg/', 'icon_class' => 'bx bxl-linkedin', 'sort_order' => 1],
                ['platform' => 'github', 'url' => 'https://github.com/rsvkg', 'icon_class' => 'bx bxl-github', 'sort_order' => 2],
                ['platform' => 'twitter', 'url' => 'https://twitter.com/rsvkg_', 'icon_class' => 'bx bxl-twitter', 'sort_order' => 3],
                ['platform' => 'facebook', 'url' => 'https://www.facebook.com/rsvkg', 'icon_class' => 'bx bxl-facebook', 'sort_order' => 4],
                ['platform' => 'instagram', 'url' => 'https://www.instagram.com/rsvkg', 'icon_class' => 'bx bxl-instagram', 'sort_order' => 5],
            ]);

            $vikash->profileStats()->createMany([
                ['label' => 'Happy Clients', 'subtitle' => 'Delivered production web apps', 'value' => 24, 'icon' => 'bi-emoji-smile', 'sort_order' => 1],
                ['label' => 'Projects', 'subtitle' => 'Laravel & full-stack builds', 'value' => 35, 'icon' => 'bi-journal-richtext', 'sort_order' => 2],
                ['label' => 'Hours Of Support', 'subtitle' => 'Debugging & optimization', 'value' => 1450, 'icon' => 'bi-headset', 'sort_order' => 3],
                ['label' => 'Technologies', 'subtitle' => 'Backend, frontend & DB', 'value' => 12, 'icon' => 'bi-code-slash', 'sort_order' => 4],
            ]);

            $vikash->projects()->createMany([
                [
                    'title' => 'Multi-Vendor E-Commerce Platform',
                    'category' => 'web',
                    'short_description' => 'Full-featured Laravel & MySQL e-commerce store with REST API.',
                    'description' => 'Built complete backend architecture, cart, checkout, order tracking, and RESTful APIs using Laravel and MySQL.',
                    'image' => 'assets/img/20230212_133136.jpg',
                    'technologies' => 'Laravel, MySQL, Bootstrap, Ajax',
                    'is_featured' => true,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'B2B Wholesale Portal',
                    'category' => 'app',
                    'short_description' => 'Enterprise B2B order management with automated Cypress test suite.',
                    'description' => 'Incremental B2B web platform featuring role-based access, invoicing, and automated Cypress E2E tests.',
                    'image' => 'assets/img/IMG_20201101_091203.jpg',
                    'technologies' => 'PHP, Laravel, Cypress, jQuery',
                    'is_featured' => true,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'College Student Portal',
                    'category' => 'card',
                    'short_description' => 'Campus resource sharing and attendance tracker.',
                    'description' => 'Built during B.Tech to help students access notes, schedules, and campus notices.',
                    'image' => 'assets/img/IMG_20210110_091702.png',
                    'technologies' => 'PHP, MySQL, HTML5, CSS3',
                    'is_featured' => false,
                    'sort_order' => 3,
                ],
            ]);

            $vikash->services()->createMany([
                ['title' => 'Laravel Backend Development', 'description' => 'Scalable web applications, REST APIs, authentication, and database architecture.', 'icon' => 'bi-server', 'sort_order' => 1],
                ['title' => 'Full-Stack Web Apps', 'description' => 'Responsive UIs using Bootstrap, Materialize, JavaScript, jQuery, and Ajax.', 'icon' => 'bi-window-sidebar', 'sort_order' => 2],
                ['title' => 'Performance & Debugging', 'description' => 'Query optimization, bug fixing, and automated Cypress & unit testing.', 'icon' => 'bi-speedometer2', 'sort_order' => 3],
            ]);

            $vikash->certifications()->createMany([
                ['title' => 'Laravel & Modern PHP Mastery', 'issuer' => 'Laracasts / Udemy', 'issue_date' => '2023', 'credential_id' => 'LMP-2023-881', 'sort_order' => 1],
                ['title' => 'MySQL Database Design', 'issuer' => 'Oracle Academy', 'issue_date' => '2022', 'credential_id' => 'SQL-2022-412', 'sort_order' => 2],
            ]);

            $vikash->awards()->createMany([
                ['title' => 'Best Engineering Project', 'issuer' => 'BBS College of Engineering', 'award_date' => '2021', 'description' => 'Recognized for building the campus student resource portal.', 'sort_order' => 1],
            ]);

            $vikash->testimonials()->createMany([
                ['author_name' => 'Ankit Mishra', 'author_role' => 'Tech Lead, LPS Web Technology', 'quote' => 'Vikash delivers clean Laravel code on tight deadlines and handles complex API integrations effortlessly.', 'sort_order' => 1],
                ['author_name' => 'Priya Singh', 'author_role' => 'Project Manager, Augurs Technology', 'quote' => 'Reliable, detail-oriented, and proactive with testing and debugging across our B2B releases.', 'sort_order' => 2],
            ]);
        }

        // 3. Rahul Sharma (UI/UX & Frontend Engineer)
        $rahul = User::updateOrCreate(
            ['username' => 'rahul'],
            [
                'name' => 'Rahul Sharma',
                'email' => 'rahul@portfoliohub.test',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
                'plan_id' => $freePlan?->id,
                'selected_theme_id' => $darkTheme?->id,
            ]
        );

        $rahul->portfolio()->updateOrCreate(
            ['user_id' => $rahul->id],
            [
                'full_name' => 'Rahul Sharma',
                'headline' => 'Frontend Architect & UI Designer',
                'typed_titles' => 'Frontend Architect, UI/UX Designer, React & Vue Developer',
                'short_bio' => 'Crafting accessible, high-performance web interfaces and design systems with 4+ years of experience.',
                'about_title' => 'Frontend & Design Systems Engineer',
                'about_subtitle' => 'Bridging visual craft with clean TypeScript & CSS architecture.',
                'about_description' => 'Focused on micro-interactions, Core Web Vitals, and scalable component libraries for SaaS startups.',
                'resume_summary' => '4+ years designing and engineering responsive web applications with React, Vue, Tailwind, and Figma.',
                'city' => 'Bengaluru, Karnataka',
                'phone' => '+91 9876543210',
                'email' => 'rahul@portfoliohub.test',
                'degree' => 'B.E. Computer Science',
                'primary_color' => '#22d3ee',
                'secondary_color' => '#0f172a',
                'font_family' => 'Poppins',
                'is_published' => true,
                'views_count' => 87,
            ]
        );

        if ($rahul->skills()->count() === 0) {
            $rahul->skills()->createMany([
                ['name' => 'TypeScript', 'percentage' => 92, 'category' => 'Frontend', 'sort_order' => 1],
                ['name' => 'React / Next.js', 'percentage' => 90, 'category' => 'Frontend', 'sort_order' => 2],
                ['name' => 'Figma & UI Systems', 'percentage' => 88, 'category' => 'Design', 'sort_order' => 3],
                ['name' => 'Tailwind CSS', 'percentage' => 95, 'category' => 'Frontend', 'sort_order' => 4],
            ]);
            $rahul->experiences()->createMany([
                ['role' => 'Senior Frontend Engineer', 'company' => 'PixelCraft Labs', 'location' => 'Bengaluru', 'start_date' => 'Jan 2023', 'end_date' => 'Present', 'is_current' => true, 'description' => "Led design system adoption across 4 SaaS products.\nImproved Lighthouse performance scores from 68 to 97.", 'sort_order' => 1],
            ]);
            $rahul->educations()->createMany([
                ['degree' => 'B.E. in Computer Science', 'institution' => 'RV College of Engineering', 'start_year' => '2016', 'end_year' => '2020', 'sort_order' => 1],
            ]);
            $rahul->projects()->createMany([
                ['title' => 'Aurora Design System', 'category' => 'web', 'short_description' => 'Open-source accessible UI component library.', 'technologies' => 'React, TypeScript, Storybook', 'sort_order' => 1],
            ]);
            $rahul->socialLinks()->createMany([
                ['platform' => 'github', 'url' => 'https://github.com/', 'icon_class' => 'bx bxl-github', 'sort_order' => 1],
                ['platform' => 'linkedin', 'url' => 'https://linkedin.com/', 'icon_class' => 'bx bxl-linkedin', 'sort_order' => 2],
            ]);
        }

        // 4. Amit Verma (Cloud & DevOps Architect)
        $amit = User::updateOrCreate(
            ['username' => 'amit'],
            [
                'name' => 'Amit Verma',
                'email' => 'amit@portfoliohub.test',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
                'plan_id' => $proPlan?->id,
                'selected_theme_id' => $cardTheme?->id,
            ]
        );

        $amit->portfolio()->updateOrCreate(
            ['user_id' => $amit->id],
            [
                'full_name' => 'Amit Verma',
                'headline' => 'Cloud & DevOps Architect',
                'typed_titles' => 'Cloud Architect, DevOps Engineer, Kubernetes Specialist',
                'short_bio' => 'Automating resilient cloud infrastructure, CI/CD pipelines, and zero-downtime Kubernetes deployments.',
                'about_title' => 'Cloud Infrastructure & SRE',
                'about_subtitle' => 'AWS Certified Solutions Architect & Kubernetes Administrator.',
                'about_description' => 'Helping engineering teams ship faster with Terraform, Docker, GitHub Actions, and observability stacks.',
                'resume_summary' => '5+ years in Linux, AWS, Kubernetes, Terraform, and high-availability MySQL/Redis clusters.',
                'city' => 'Pune, Maharashtra',
                'phone' => '+91 9123456780',
                'email' => 'amit@portfoliohub.test',
                'degree' => 'M.Tech Cloud Computing',
                'primary_color' => '#6366f1',
                'secondary_color' => '#1e1b4b',
                'font_family' => 'Raleway',
                'is_published' => true,
                'views_count' => 63,
            ]
        );

        if ($amit->skills()->count() === 0) {
            $amit->skills()->createMany([
                ['name' => 'AWS & Terraform', 'percentage' => 94, 'category' => 'Cloud', 'sort_order' => 1],
                ['name' => 'Docker & Kubernetes', 'percentage' => 90, 'category' => 'DevOps', 'sort_order' => 2],
                ['name' => 'CI/CD Pipelines', 'percentage' => 88, 'category' => 'Automation', 'sort_order' => 3],
                ['name' => 'Linux & Networking', 'percentage' => 92, 'category' => 'Systems', 'sort_order' => 4],
            ]);
            $amit->experiences()->createMany([
                ['role' => 'Lead DevOps Engineer', 'company' => 'CloudScale India', 'location' => 'Pune', 'start_date' => '2021', 'end_date' => 'Present', 'is_current' => true, 'description' => "Reduced AWS spend by 32% via spot instances and autoscaling.\nManaged multi-region EKS clusters.", 'sort_order' => 1],
            ]);
            $amit->educations()->createMany([
                ['degree' => 'M.Tech in Cloud Computing', 'institution' => 'COEP Technological University', 'start_year' => '2018', 'end_year' => '2020', 'sort_order' => 1],
            ]);
            $amit->projects()->createMany([
                ['title' => 'Zero-Downtime K8s GitOps', 'category' => 'app', 'short_description' => 'ArgoCD + Terraform multi-env starter kit.', 'technologies' => 'Kubernetes, ArgoCD, Terraform', 'sort_order' => 1],
            ]);
            $amit->socialLinks()->createMany([
                ['platform' => 'github', 'url' => 'https://github.com/', 'icon_class' => 'bx bxl-github', 'sort_order' => 1],
                ['platform' => 'linkedin', 'url' => 'https://linkedin.com/', 'icon_class' => 'bx bxl-linkedin', 'sort_order' => 2],
            ]);
        }
    }
}
