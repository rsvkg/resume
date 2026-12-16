<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model
{
    protected $fillable = [
        'user_id', 'role', 'company', 'location', 'start_date', 'end_date',
        'is_current', 'description', 'skills_used', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_current' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function descriptionLines(): array
    {
        if (!$this->description) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->description))));
    }
}
