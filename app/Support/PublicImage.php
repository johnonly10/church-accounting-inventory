<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Pictures kept in public/Images.
 */
class PublicImage
{
    /**
     * Save an upload under a name no other picture has. Returns the path to keep, for example Images/Events/....jpg
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->extension();

        $file->move(public_path($folder), $name);

        return $folder . '/' . $name;
    }

    public static function delete(?string $path): void
    {
        $path = $path ? ltrim(str_replace('\\', '/', $path), '/') : '';

        if (Str::startsWith($path, 'Images/') && !Str::contains($path, '..') && File::isFile(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
