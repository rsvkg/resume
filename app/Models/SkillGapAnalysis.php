<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillGapAnalysis extends Model
{
    protected $fillable = [
        'user_id', 'target_role', 'mastered_skills', 'improving_skills',
        'missing_skills', 'priority_map', 'estimated_hours',
    ];

    protected function casts(): array
    {
        return [
            'mastered_skills' => 'array',
            'improving_skills' => 'array',
            'missing_skills' => 'array',
            'priority_map' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
