<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Store and optimize an uploaded image on the public disk.
     * Resizes images exceeding $maxWidth/$maxHeight while preserving aspect ratio.
     */
    public static function storeOptimized(UploadedFile $file, string $directory, int $maxWidth = 1200, int $maxHeight = 1200, int $quality = 82): string
    {
        if (!function_exists('imagecreatefromstring')) {
            return $file->store($directory, 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        $src = $raw ? @imagecreatefromstring($raw) : false;

        if (!$src) {
            return $file->store($directory, 'public');
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $scale = min($maxWidth / max($origW, 1), $maxHeight / max($origH, 1), 1.0);
        $newW = max((int) round($origW * $scale), 1);
        $newH = max((int) round($origH * $scale), 1);

        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefilledrectangle($dst, 0, 0, $newW, $newH, $transparent);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

        $ext = strtolower($file->getClientOriginalExtension());
        $isPng = $ext === 'png';
        $filename = Str::random(40) . ($isPng ? '.png' : '.jpg');
        $relativePath = trim($directory, '/') . '/' . $filename;

        ob_start();
        if ($isPng) {
            imagepng($dst, null, 7);
        } else {
            imagejpeg($dst, null, $quality);
        }
        $bytes = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        Storage::disk('public')->put($relativePath, (string) $bytes);

        return $relativePath;
    }
}
