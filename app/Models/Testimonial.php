<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = ['user_id', 'author_name', 'author_role', 'quote', 'author_image', 'sort_order'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function authorImageUrl(): string
    {
        if (!$this->author_image) {
            return asset('assets/img/IMG_20220825_202454_1.jpg');
        }
        if (str_starts_with($this->author_image, 'http://') || str_starts_with($this->author_image, 'https://') || str_starts_with($this->author_image, 'assets/')) {
            return str_starts_with($this->author_image, 'assets/') ? asset($this->author_image) : $this->author_image;
        }
        return asset('storage/' . ltrim($this->author_image, '/'));
    }
}
