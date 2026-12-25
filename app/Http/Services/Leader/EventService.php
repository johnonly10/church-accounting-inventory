<?php

namespace App\Http\Services\Leader;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Leader\Event;
use App\Support\PublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventService
{
    use ManagesRecords;

    protected function model(): string
    {
        return Event::class;
    }

    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function getPaginatedEvents(Request $request)
    {
        return $this->applyFilters(Event::query(), $request)->orderBy('id')->paginate(10)->withQueryString();
    }

    public function getArchivedEvents(Request $request)
    {
        return $this->applyFilters(Event::onlyTrashed(), $request)->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    private function upload($image): string
    {
        return PublicImage::store($image, 'Images/Events');
    }

    /**
     * Remove a picture that no event uses any more. Older events can share one picture.
     */
    private function delete(?string $imagePath): void
    {
        if ($imagePath && !Event::withTrashed()->where('image_path', $imagePath)->exists()) {
            PublicImage::delete($imagePath);
        }
    }

    public function create(array $data): Model
    {
        $data['image_path'] = $this->upload($data['image_path']);
        $data['slug'] = Str::slug($data['name']);

        return Event::create($data);
    }

    public function update(Model $record, array $data): Model
    {
        $image = $data['image_path'] ?? null;
        unset($data['image_path'], $data['remove_image']);

        $oldImage = null;

        if ($image) {
            $oldImage = $record->image_path;
            $data['image_path'] = $this->upload($image);
        }

        $data['slug'] = Str::slug($data['name']);
        $record->update($data);

        $this->delete($oldImage);

        return $record;
    }

    public function forceDelete($id): bool
    {
        $event = $this->findArchived($id);
        $event->forceDelete();

        $this->delete($event->image_path);

        return true;
    }
}
