<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobMarketSnapshot extends Model
{
    protected $fillable = [
        'career_market_source_id', 'country', 'state', 'city', 'industry',
        'role_title', 'experience_level', 'salary_min', 'salary_max', 'salary_currency',
        'demand_score', 'remote_share_pct', 'top_skills', 'emerging_skills',
        'declining_skills', 'forecast_6m', 'forecast_1y', 'forecast_3y', 'forecast_5y',
        'confidence_level', 'collected_at',
    ];

    protected function casts(): array
    {
        return [
            'top_skills' => 'array',
            'emerging_skills' => 'array',
            'declining_skills' => 'array',
            'forecast_6m' => 'array',
            'forecast_1y' => 'array',
            'forecast_3y' => 'array',
            'forecast_5y' => 'array',
            'collected_at' => 'datetime',
        ];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(CareerMarketSource::class, 'career_market_source_id');
    }
}
