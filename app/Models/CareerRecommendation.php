<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerRecommendation extends Model
{
    protected $fillable = [
        'user_id', 'career_analysis_id', 'role_title', 'match_reason',
        'required_skills', 'matched_skills', 'missing_skills', 'readiness_percentage',
        'experience_required', 'career_progression', 'learning_resources', 'outlook_summary',
    ];

    protected function casts(): array
    {
        return [
            'required_skills' => 'array',
            'matched_skills' => 'array',
            'missing_skills' => 'array',
            'learning_resources' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
