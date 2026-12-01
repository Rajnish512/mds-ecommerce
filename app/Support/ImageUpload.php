<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Saves uploaded images under public/uploads/<folder> and returns the relative path. */
class ImageUpload
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $ext = strtolower($file->guessExtension() ?: 'jpg');
        $name = now()->format('YmdHis') . '-' . Str::random(10) . '.' . $ext;
        $file->move($dir, $name);

        return 'uploads/' . $folder . '/' . $name;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
