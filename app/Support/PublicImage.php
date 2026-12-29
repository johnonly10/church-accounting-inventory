<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

// Pictures kept in public/Images
class PublicImage
{
    // The widest each copy can be
    private const COPIES = ['tiny' => 400, 'small' => 800, 'large' => 1600];

    // Returns the saved path, like Images/Events/photo.jpg
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->extension();

        $file->move(public_path($folder), $name);
        self::makeCopies($folder . '/' . $name);

        return $folder . '/' . $name;
    }

    // The small copy of a picture for phones and cards, or the picture itself when it has none
    public static function small(?string $path): string
    {
        return self::copy($path, 'small');
    }

    // For a wide place on a page, much lighter than the photo of a camera
    public static function large(?string $path): string
    {
        return self::copy($path, 'large');
    }

    // The copies for cards, so the browser takes the one that fits the screen
    public static function srcset(?string $path): string
    {
        $found = [];

        foreach (['tiny', 'small'] as $name) {
            $copy = self::copyPath((string) $path, $name);

            if ($size = File::isFile(public_path($copy)) ? @getimagesize(public_path($copy)) : false) {
                // A space in a name would end the address
                $found[] = str_replace([' ', ','], ['%20', '%2C'], asset($copy)) . " {$size[0]}w";
            }
        }

        return implode(', ', $found);
    }

    // Copies that are not wider than the picture itself. Skipped without the GD extension
    public static function makeCopies(string $path): bool
    {
        if (!function_exists('imagewebp') || !($image = @imagecreatefromstring((string) @file_get_contents(public_path($path))))) {
            return false;
        }

        imagepalettetotruecolor($image);

        foreach (self::COPIES as $name => $width) {
            // The small one is always there, because cards use it
            if ($name !== 'small' && imagesx($image) <= $width * ($name === 'large' ? 0.5 : 1)) {
                continue;
            }

            $copy = imagesx($image) > $width ? imagescale($image, $width, -1, IMG_BICUBIC) : $image;
            imagesavealpha($copy, true);
            imagewebp($copy, public_path(self::copyPath($path, $name)), 74);
        }

        return true;
    }

    public static function isCopy(string $path): bool
    {
        return (bool) preg_match('/-(' . implode('|', array_keys(self::COPIES)) . ')\.webp$/', $path);
    }

    private static function copy(?string $path, string $name): string
    {
        $copy = self::copyPath((string) $path, $name);

        return File::isFile(public_path($copy)) ? $copy : (string) $path;
    }

    private static function copyPath(string $path, string $name): string
    {
        return preg_replace('/\.\w+$/', '', $path) . "-{$name}.webp";
    }

    public static function delete(?string $path): void
    {
        $path = $path ? ltrim(str_replace('\\', '/', $path), '/') : '';

        if (Str::startsWith($path, 'Images/') && !Str::contains($path, '..') && File::isFile(public_path($path))) {
            File::delete([public_path($path), ...array_map(fn($name) => public_path(self::copyPath($path, $name)), array_keys(self::COPIES))]);
        }
    }
}
