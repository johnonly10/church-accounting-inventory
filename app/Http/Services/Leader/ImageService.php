<?php

namespace App\Http\Services\Leader;

use App\Models\Leader\Image;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageService
{
    public function getAuthImages()
    {
        $images = Image::query()
            ->where('is_active', true)
            ->whereIn('type', ['logo', 'background', 'background_2'])
            ->get()
            ->keyBy('type');

        return [
            'logoPath' => $images['logo']->path ?? null,
            'bgPath' => $images['background']->path ?? null,
            'bg2Path' => $images['background_2']->path ?? null
        ];
    }

    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('path', 'like', "%{$search}%");
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return $query;
    }

    public function getPaginatedImages(Request $request)
    {
        $query = Image::query();
        $query = $this->applyFilters($query, $request);
        return $query->orderBy('id')->paginate(10)->withQueryString();
    }

    public function store(array $validated, bool $isActive, $file): Image
    {
        return $this->save(new Image, $validated, $isActive, $file);
    }

    public function update(Image $image, array $validated, bool $isActive, $file = null): Image
    {
        return $this->save($image, $validated, $isActive, $file);
    }

    /**
     * The old picture is removed only after the new one is saved, so a failure never leaves the site without one.
     */
    private function save(Image $image, array $validated, bool $isActive, ?UploadedFile $file): Image
    {
        $oldPath = $image->path;
        $newPath = $file ? $this->uploadImage($validated, $file) : null;

        try {
            DB::transaction(function () use ($image, $validated, $isActive, $newPath) {
                if ($isActive) {
                    Image::where('type', $validated['type'])
                        ->whereKeyNot($image->id)
                        ->update(['is_active' => false]);
                }

                $image->type      = $validated['type'];
                $image->name      = $validated['name'];
                $image->is_active = $isActive;
                $image->path      = $newPath ?? $image->path;
                $image->save();
            });
        } catch (\Throwable $e) {
            $this->deleteFile($newPath);

            throw $e;
        }

        if ($newPath) {
            $this->deleteFile($oldPath);
        }

        return $image;
    }

    private function uploadImage(array $validated, UploadedFile $file): string
    {
        // The ending comes from the picture itself. The name a visitor gave the file is never used.
        $filename =
            $validated['type'] . '-' .
            Str::limit(Str::slug($validated['name']), 100, '') . '-' .
            now()->format('YmdHis') . '-' .
            Str::random(6) . '.' .
            $file->extension();

        $file->move(public_path('Images'), $filename);

        return 'Images/' . $filename;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && File::isFile(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    public function destroy(Image $image): void
    {
        $image->delete();
        $this->deleteFile($image->path);
    }
}
