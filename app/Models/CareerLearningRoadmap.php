<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerLearningRoadmap extends Model
{
    protected $fillable = ['user_id', 'target_role', 'horizon_days', 'milestones', 'resources'];

    protected function casts(): array
    {
        return ['milestones' => 'array', 'resources' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
