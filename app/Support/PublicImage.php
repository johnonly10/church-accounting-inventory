<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

// Pictures kept in public/Images
class PublicImage
{
    // Returns the saved path, like Images/Events/photo.jpg
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->extension();

        $file->move(public_path($folder), $name);
        self::makeSmall($folder . '/' . $name);

        return $folder . '/' . $name;
    }

    // The small copy of a picture for phones and cards, or the picture itself when it has none
    public static function small(?string $path): string
    {
        $small = self::smallPath((string) $path);

        return File::isFile(public_path($small)) ? $small : (string) $path;
    }

    // Small copy, at most 800px wide. Skipped without the GD extension
    public static function makeSmall(string $path): void
    {
        if (!function_exists('imagewebp') || !($image = @imagecreatefromstring((string) @file_get_contents(public_path($path))))) {
            return;
        }

        if (imagesx($image) > 800) {
            $image = imagescale($image, 800, -1, IMG_BICUBIC);
        }

        imagepalettetotruecolor($image);
        imagesavealpha($image, true);
        imagewebp($image, public_path(self::smallPath($path)), 76);
    }

    private static function smallPath(string $path): string
    {
        return preg_replace('/\.\w+$/', '', $path) . '-small.webp';
    }

    public static function delete(?string $path): void
    {
        $path = $path ? ltrim(str_replace('\\', '/', $path), '/') : '';

        if (Str::startsWith($path, 'Images/') && !Str::contains($path, '..') && File::isFile(public_path($path))) {
            File::delete([public_path($path), public_path(self::smallPath($path))]);
        }
    }
}
