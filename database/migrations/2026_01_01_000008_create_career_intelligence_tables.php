<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('country', 80)->default('India');
            $table->string('state', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('preferred_locations', 255)->nullable();
            $table->unsignedSmallInteger('search_radius_km')->default(50);
            $table->string('work_mode', 30)->default('any');
            $table->unsignedInteger('expected_salary_min')->nullable();
            $table->unsignedInteger('expected_salary_max')->nullable();
            $table->string('salary_currency', 10)->default('INR');
            $table->string('experience_level', 40)->default('mid');
            $table->string('job_type', 40)->default('full-time');
            $table->string('preferred_industry', 80)->default('Software & IT');
            $table->string('target_role', 120)->nullable();
            $table->boolean('ai_consent_given')->default(false);
            $table->timestamps();
        });

        Schema::create('career_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('source_type', 30)->default('profile');
            $table->foreignId('resume_id')->nullable()->constrained('resumes')->nullOnDelete();
            $table->string('source_filename')->nullable();
            $table->string('target_role', 120)->nullable();
            $table->unsignedTinyInteger('ats_score')->default(0);
            $table->json('category_scores')->nullable();
            $table->json('missing_keywords')->nullable();
            $table->json('weak_sections')->nullable();
            $table->json('recommendations')->nullable();
            $table->json('before_after_tips')->nullable();
            $table->string('ai_provider_used', 40)->default('local-heuristic');
            $table->string('raw_text_hash', 64)->nullable();
            $table->timestamps();
        });

        Schema::create('resume_analysis_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_analysis_id')->constrained('career_analyses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('extracted_name', 120)->nullable();
            $table->json('extracted_contacts')->nullable();
            $table->text('extracted_summary')->nullable();
            $table->decimal('total_experience_years', 4, 1)->default(0);
            $table->json('job_roles')->nullable();
            $table->json('technical_skills')->nullable();
            $table->json('soft_skills')->nullable();
            $table->json('education')->nullable();
            $table->json('certifications')->nullable();
            $table->json('projects')->nullable();
            $table->json('achievements')->nullable();
            $table->json('industries')->nullable();
            $table->longText('raw_text')->nullable();
            $table->timestamps();
        });

        Schema::create('career_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('career_analysis_id')->nullable()->constrained('career_analyses')->nullOnDelete();
            $table->string('role_title', 120);
            $table->text('match_reason')->nullable();
            $table->json('required_skills')->nullable();
            $table->json('matched_skills')->nullable();
            $table->json('missing_skills')->nullable();
            $table->unsignedTinyInteger('readiness_percentage')->default(0);
            $table->string('experience_required', 60)->nullable();
            $table->string('career_progression', 191)->nullable();
            $table->json('learning_resources')->nullable();
            $table->text('outlook_summary')->nullable();
            $table->timestamps();
        });

        Schema::create('skill_gap_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('target_role', 120);
            $table->json('mastered_skills')->nullable();
            $table->json('improving_skills')->nullable();
            $table->json('missing_skills')->nullable();
            $table->json('priority_map')->nullable();
            $table->unsignedSmallInteger('estimated_hours')->default(0);
            $table->timestamps();
        });

        Schema::create('career_learning_roadmaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('target_role', 120);
            $table->unsignedSmallInteger('horizon_days')->default(30);
            $table->json('milestones')->nullable();
            $table->json('resources')->nullable();
            $table->timestamps();
        });

        Schema::create('career_market_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('provider_type', 40)->default('benchmark');
            $table->string('source_url', 255)->nullable();
            $table->text('methodology')->nullable();
            $table->timestamp('last_collected_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('job_market_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_market_source_id')->nullable()->constrained('career_market_sources')->nullOnDelete();
            $table->string('country', 80)->default('India');
            $table->string('state', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('industry', 80)->default('Software & IT');
            $table->string('role_title', 120);
            $table->string('experience_level', 40)->default('mid');
            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();
            $table->string('salary_currency', 10)->default('INR');
            $table->unsignedTinyInteger('demand_score')->default(75);
            $table->unsignedTinyInteger('remote_share_pct')->default(30);
            $table->json('top_skills')->nullable();
            $table->json('emerging_skills')->nullable();
            $table->json('declining_skills')->nullable();
            $table->json('forecast_6m')->nullable();
            $table->json('forecast_1y')->nullable();
            $table->json('forecast_3y')->nullable();
            $table->json('forecast_5y')->nullable();
            $table->string('confidence_level', 30)->default('Medium');
            $table->timestamp('collected_at')->nullable();
            $table->timestamps();
        });

        Schema::create('job_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('external_id', 120)->nullable();
            $table->string('title', 180);
            $table->string('company', 140)->nullable();
            $table->string('location', 140)->nullable();
            $table->string('work_mode', 30)->default('onsite');
            $table->string('salary_text', 100)->nullable();
            $table->string('experience_required', 60)->nullable();
            $table->json('required_skills')->nullable();
            $table->text('description_summary')->nullable();
            $table->string('posted_at', 40)->nullable();
            $table->string('source_name', 80)->nullable();
            $table->string('apply_url', 255)->nullable();
            $table->unsignedTinyInteger('match_percentage')->default(0);
            $table->boolean('is_live_api')->default(false);
            $table->timestamps();
        });

        Schema::create('saved_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_recommendation_id')->nullable()->constrained('job_recommendations')->nullOnDelete();
            $table->string('title', 180);
            $table->string('company', 140)->nullable();
            $table->string('location', 140)->nullable();
            $table->string('salary_text', 100)->nullable();
            $table->string('source_name', 80)->nullable();
            $table->string('apply_url', 255)->nullable();
            $table->string('status', 30)->default('saved');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('career_assistant_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->longText('answer');
            $table->json('context_summary')->nullable();
            $table->string('provider', 40)->default('local-assistant');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_assistant_messages');
        Schema::dropIfExists('saved_jobs');
        Schema::dropIfExists('job_recommendations');
        Schema::dropIfExists('job_market_snapshots');
        Schema::dropIfExists('career_market_sources');
        Schema::dropIfExists('career_learning_roadmaps');
        Schema::dropIfExists('skill_gap_analyses');
        Schema::dropIfExists('career_recommendations');
        Schema::dropIfExists('resume_analysis_results');
        Schema::dropIfExists('career_analyses');
        Schema::dropIfExists('career_preferences');
    }
};
