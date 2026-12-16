<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'user_id', 'title', 'category', 'short_description', 'description',
        'image', 'project_url', 'github_url', 'client', 'completion_date',
        'technologies', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function imageUrl(): string
    {
        if (!$this->image) {
            return asset('assets/img/20230212_133136.jpg');
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, 'assets/')) {
            return str_starts_with($this->image, 'assets/') ? asset($this->image) : $this->image;
        }
        return asset('storage/' . ltrim($this->image, '/'));
    }
}
