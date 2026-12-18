<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerPreference extends Model
{
    protected $fillable = [
        'user_id', 'country', 'state', 'city', 'preferred_locations',
        'search_radius_km', 'work_mode', 'expected_salary_min', 'expected_salary_max',
        'salary_currency', 'experience_level', 'job_type', 'preferred_industry',
        'target_role', 'ai_consent_given',
    ];

    protected function casts(): array
    {
        return ['ai_consent_given' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
