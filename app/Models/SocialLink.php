<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends Model
{
    protected $fillable = ['user_id', 'platform', 'url', 'icon_class', 'sort_order'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function defaultIconFor(string $platform): string
    {
        return match (strtolower(trim($platform))) {
            'linkedin' => 'bx bxl-linkedin',
            'github' => 'bx bxl-github',
            'twitter', 'x' => 'bx bxl-twitter',
            'facebook' => 'bx bxl-facebook',
            'instagram' => 'bx bxl-instagram',
            'youtube' => 'bx bxl-youtube',
            'dribbble' => 'bx bxl-dribbble',
            'behance' => 'bx bxl-behance',
            default => 'bx bx-globe',
        };
    }
}
