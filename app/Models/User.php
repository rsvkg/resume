<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'plan_id',
        'selected_theme_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function selectedTheme(): BelongsTo
    {
        return $this->belongsTo(Theme::class, 'selected_theme_id');
    }

    public function portfolio(): HasOne
    {
        return $this->hasOne(Portfolio::class);
    }

    public function resume(): HasOne
    {
        return $this->hasOne(Resume::class)->where('is_default', true);
    }

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class)->orderByDesc('is_default')->orderBy('id');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('sort_order')->orderBy('id');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderBy('id','desc');
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderBy('sort_order')->orderBy('id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class)->orderBy('sort_order')->orderBy('id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('sort_order')->orderBy('id');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class)->orderBy('sort_order')->orderBy('id');
    }

    public function awards(): HasMany
    {
        return $this->hasMany(Award::class)->orderBy('sort_order')->orderBy('id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class)->orderBy('sort_order')->orderBy('id');
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('sort_order')->orderBy('id');
    }

    public function profileStats(): HasMany
    {
        return $this->hasMany(ProfileStat::class)->orderBy('sort_order')->orderBy('id');
    }

    public function contactMessages(): HasMany
    {
        return $this->hasMany(ContactMessage::class)->latest();
    }

    public function portfolioViews(): HasMany
    {
        return $this->hasMany(PortfolioView::class);
    }

    public function careerPreference(): HasOne
    {
        return $this->hasOne(CareerPreference::class);
    }

    public function careerAnalyses(): HasMany
    {
        return $this->hasMany(CareerAnalysis::class)->latest();
    }

    public function careerRecommendations(): HasMany
    {
        return $this->hasMany(CareerRecommendation::class)->orderByDesc('readiness_percentage');
    }

    public function skillGapAnalyses(): HasMany
    {
        return $this->hasMany(SkillGapAnalysis::class)->latest();
    }

    public function learningRoadmaps(): HasMany
    {
        return $this->hasMany(CareerLearningRoadmap::class)->orderBy('horizon_days');
    }

    public function jobRecommendations(): HasMany
    {
        return $this->hasMany(JobRecommendation::class)->orderByDesc('match_percentage');
    }

    public function savedJobs(): HasMany
    {
        return $this->hasMany(SavedJob::class)->latest();
    }

    public function careerAssistantMessages(): HasMany
    {
        return $this->hasMany(CareerAssistantMessage::class)->latest();
    }
}
