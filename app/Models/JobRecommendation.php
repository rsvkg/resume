<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobRecommendation extends Model
{
    protected $fillable = [
        'user_id', 'external_id', 'title', 'company', 'location', 'work_mode',
        'salary_text', 'experience_required', 'required_skills', 'description_summary',
        'posted_at', 'source_name', 'apply_url', 'match_percentage', 'is_live_api',
    ];

    protected function casts(): array
    {
        return [
            'required_skills' => 'array',
            'is_live_api' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
