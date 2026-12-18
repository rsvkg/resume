<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CareerAnalysis extends Model
{
    protected $fillable = [
        'user_id', 'source_type', 'resume_id', 'source_filename', 'target_role',
        'ats_score', 'category_scores', 'missing_keywords', 'weak_sections',
        'recommendations', 'before_after_tips', 'ai_provider_used', 'raw_text_hash',
    ];

    protected function casts(): array
    {
        return [
            'category_scores' => 'array',
            'missing_keywords' => 'array',
            'weak_sections' => 'array',
            'recommendations' => 'array',
            'before_after_tips' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(ResumeAnalysisResult::class);
    }
}
