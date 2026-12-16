<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resume extends Model
{
    public const DEFAULT_SECTIONS = [
        'summary',
        'experience',
        'education',
        'skills',
        'projects',
        'certifications',
        'awards',
        'languages',
    ];

    public const TEMPLATES = [
        'classic' => 'Classic Professional',
        'modern' => 'Modern Sidebar',
        'executive' => 'Executive Clean',
        'minimal' => 'Minimalist ATS',
    ];

    protected $fillable = [
        'user_id',
        'uploaded_file_path',
        'uploaded_file_name',
        'uploaded_file_type',
        'uploaded_file_size',
        'template',
        'font_family',
        'font_size',
        'primary_color',
        'show_photo',
        'show_download_button',
        'public_resume_source',
        'custom_summary',
        'languages',
        'visible_sections',
        'section_order',
        'last_generated_at',
    ];

    protected function casts(): array
    {
        return [
            'show_photo' => 'boolean',
            'show_download_button' => 'boolean',
            'visible_sections' => 'array',
            'section_order' => 'array',
            'last_generated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function forUser(User $user): self
    {
        return $user->resume()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'template' => 'classic',
                'font_family' => 'DejaVu Sans',
                'font_size' => 11,
                'primary_color' => $user->portfolio?->primary_color ?: '#149ddd',
                'show_photo' => true,
                'show_download_button' => true,
                'public_resume_source' => 'generated',
                'languages' => 'English, Hindi',
                'visible_sections' => self::DEFAULT_SECTIONS,
                'section_order' => self::DEFAULT_SECTIONS,
            ]
        );
    }

    public function orderedVisibleSections(): array
    {
        $visible = $this->visible_sections ?? self::DEFAULT_SECTIONS;
        $order = $this->section_order ?? self::DEFAULT_SECTIONS;
        $ordered = array_values(array_intersect($order, $visible));
        foreach ($visible as $sec) {
            if (!in_array($sec, $ordered, true)) {
                $ordered[] = $sec;
            }
        }
        return $ordered;
    }

    public function formattedFileSize(): string
    {
        $bytes = (int) ($this->uploaded_file_size ?? 0);
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1) . ' KB';
        }
        return round($bytes / 1048576, 2) . ' MB';
    }
}
