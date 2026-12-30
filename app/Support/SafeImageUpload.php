<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class SafeImageUpload
{
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public static function store(
        UploadedFile $file,
        string $subDir,
        string $prefix,
        ?string $previousRelativePath = null
    ): string {
        $mime = (string) $file->getMimeType();
        $ext = self::MIME_TO_EXT[$mime] ?? null;

        if ($ext === null) {
            throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }

        $relativeDir = 'uploads/' . trim($subDir, '/');
        $absoluteDir = public_path($relativeDir);
        if (! File::exists($absoluteDir)) {
            File::makeDirectory($absoluteDir, 0755, true);
        }

        // Derive filename and extension strictly from server-detected MIME type, never client filename.
        $filename = $prefix . '_' . time() . '_' . Str::lower(Str::random(8)) . '.' . $ext;
        $file->move($absoluteDir, $filename);

        if ($previousRelativePath !== null) {
            self::delete($previousRelativePath);
        }

        return $relativeDir . '/' . $filename;
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'uploads/') || str_contains($relativePath, '..')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
