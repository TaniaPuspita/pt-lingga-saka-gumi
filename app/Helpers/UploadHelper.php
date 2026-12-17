<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UploadHelper
{
    public static function store(
        UploadedFile $file,
        string $directory
    ): string {
        return $file->store($directory, 'public')
            ?: throw new RuntimeException('Gagal menyimpan file.');
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function replaceImage(
        ?UploadedFile $file,
        ?string $oldPath,
        string $directory
    ): ?string {
        if (! $file) {
            return $oldPath;
        }

        $newPath = self::store($file, $directory);

        if (
            $oldPath
            && str_starts_with($oldPath, $directory.'/')
            && Storage::disk('public')->exists($oldPath)
        ) {
            self::delete($oldPath);
        }

        return $newPath;
    }
}