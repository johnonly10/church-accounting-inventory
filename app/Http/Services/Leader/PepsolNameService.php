<?php

namespace App\Http\Services\Leader;

use App\Models\Leader\PepsolName;
use App\Support\PublicImage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PepsolNameService
{
    private const FOLDER = 'Images/Pepsol/Name';

    public function getPaginatedNames(Request $request)
    {
        $query = PepsolName::orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    public function create(array $data): PepsolName
    {
        $data['image'] = $this->upload($data['image']);

        return PepsolName::create($data);
    }

    public function update(PepsolName $pepsolName, array $data): void
    {
        $oldImage = null;

        if ($data['image'] ?? null) {
            $oldImage = $pepsolName->image;
            $data['image'] = $this->upload($data['image']);
        } else {
            unset($data['image']);
        }

        $pepsolName->update($data);
        $this->deleteUnusedImage($oldImage);
    }

    /**
     * False when the name still has lessons, so it was kept. The database deletes the lessons
     * of a name together with it, and the members' progress and quiz results too.
     */
    public function delete(PepsolName $pepsolName): bool
    {
        if ($pepsolName->lessons()->exists()) {
            return false;
        }

        $pepsolName->delete();
        $this->deleteUnusedImage($pepsolName->image);

        return true;
    }

    private function upload(UploadedFile $image): string
    {
        return basename(PublicImage::store($image, self::FOLDER));
    }

    private function deleteUnusedImage(?string $image): void
    {
        if ($image && !PepsolName::where('image', $image)->exists()) {
            PublicImage::delete(self::FOLDER . '/' . $image);
        }
    }
}
