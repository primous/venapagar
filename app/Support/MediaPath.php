<?php

namespace App\Support;

class MediaPath
{
    public static function resolve(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $clean = ltrim($path, '/');

        if (file_exists(public_path($clean))) {
            return $clean;
        }

        if (file_exists(public_path('storage/'.$clean))) {
            return 'storage/'.$clean;
        }

        return str_starts_with($clean, 'images/') || str_starts_with($clean, 'storage/')
            ? $clean
            : 'storage/'.$clean;
    }
}
