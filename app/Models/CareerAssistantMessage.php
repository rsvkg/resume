<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerAssistantMessage extends Model
{
    protected $fillable = ['user_id', 'question', 'answer', 'context_summary', 'provider'];

    protected function casts(): array
    {
        return ['context_summary' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
