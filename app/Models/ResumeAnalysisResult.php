<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeAnalysisResult extends Model
{
    protected $fillable = [
        'career_analysis_id', 'user_id', 'extracted_name', 'extracted_contacts',
        'extracted_summary', 'total_experience_years', 'job_roles', 'technical_skills',
        'soft_skills', 'education', 'certifications', 'projects', 'achievements',
        'industries', 'raw_text',
    ];

    protected function casts(): array
    {
        return [
            'extracted_contacts' => 'array',
            'job_roles' => 'array',
            'technical_skills' => 'array',
            'soft_skills' => 'array',
            'education' => 'array',
            'certifications' => 'array',
            'projects' => 'array',
            'achievements' => 'array',
            'industries' => 'array',
        ];
    }

    public function analysis(): BelongsTo
    {
        return $this->belongsTo(CareerAnalysis::class, 'career_analysis_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
