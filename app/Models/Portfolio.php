<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'headline',
        'typed_titles',
        'short_bio',
        'about_title',
        'about_subtitle',
        'about_description',
        'resume_summary',
        'birthday',
        'age',
        'degree',
        'phone',
        'email',
        'website',
        'city',
        'address',
        'map_embed_url',
        'profile_image',
        'hero_image',
        'resume_pdf',
        'primary_color',
        'secondary_color',
        'font_family',
        'meta_title',
        'meta_description',
        'og_image',
        'custom_domain',
        'is_published',
        'views_count',
        'resume_downloads_count',
        'show_facts',
        'show_portfolio',
        'show_services',
        'show_certifications',
        'show_awards',
        'show_testimonials',
        'show_contact_form',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_facts' => 'boolean',
            'show_portfolio' => 'boolean',
            'show_services' => 'boolean',
            'show_certifications' => 'boolean',
            'show_awards' => 'boolean',
            'show_testimonials' => 'boolean',
            'show_contact_form' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolveAssetUrl(?string $path, string $fallback = 'assets/img/IMG_20220825_202454_1.jpg'): string
    {
        if (!$path) {
            return asset($fallback);
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }
        return asset('storage/' . ltrim($path, '/'));
    }

    public function profileImageUrl(): string
    {
        return $this->resolveAssetUrl($this->profile_image, 'assets/img/IMG_20220825_202454_1.jpg');
    }

    public function heroImageUrl(): string
    {
        return $this->resolveAssetUrl($this->hero_image, 'assets/img/IMG_20210110_091702.png');
    }

    public function resumePdfUrl(): ?string
    {
        if (!$this->resume_pdf) {
            return null;
        }
        return $this->resolveAssetUrl($this->resume_pdf);
    }

    public function ogImageUrl(): string
    {
        return $this->resolveAssetUrl($this->og_image ?: $this->profile_image, 'assets/img/IMG_20220825_202454_1.jpg');
    }

    public static function isTrustedMapUrl(?string $url): bool
    {
        if (!$url) {
            return false;
        }
        $parsed = parse_url($url);
        if (!$parsed || ($parsed['scheme'] ?? '') !== 'https') {
            return false;
        }
        $host = strtolower($parsed['host'] ?? '');
        return in_array($host, ['www.google.com', 'maps.google.com'], true);
    }
}
