<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Helper sederhana untuk upload gambar ke public/uploads
 * (tidak perlu menjalankan php artisan storage:link).
 */
class Media
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $directory = public_path('uploads/'.$folder);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = Str::random(32).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/'.$folder.'/'.$filename;
    }

    public static function delete(?string $path): void
    {
        // gambar placeholder bawaan tidak boleh dihapus
        if ($path && str_starts_with($path, 'uploads/')) {
            File::delete(public_path($path));
        }
    }

    public static function url(?string $path, string $fallback): string
    {
        return asset($path ?: $fallback);
    }
}
