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
        return $this->applyFilters(Event::withCount('members'), $request)->orderBy('id')->paginate(10)->withQueryString();
    }

    public function getArchivedEvents(Request $request)
    {
        return $this->applyFilters(Event::onlyTrashed()->withCount('members'), $request)->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    /**
     * The members who joined, the latest first.
     */
    public function getMembers(Event $event, Request $request)
    {
        return $event->members()
            ->with(['department', 'ministry'])
            ->when($request->filled('search'), fn($query) => $query->where('users.name', 'like', "%{$request->search}%"))
            ->orderByPivot('created_at', 'desc')
            ->orderByPivot('id', 'desc')
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * The address of an event's page. A number is added when another event already has it.
     */
    private function slug(string $name, ?int $ignore = null): string
    {
        $base = Str::limit(Str::slug($name) ?: 'event', 240, '');
        $slug = $base;

        for ($number = 2; Event::withTrashed()->where('slug', $slug)->whereKeyNot($ignore)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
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
        $data['slug'] = $this->slug($data['name']);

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

        // The address only changes with the name, so shared links keep working.
        if ($data['name'] !== $record->name) {
            $data['slug'] = $this->slug($data['name'], $record->id);
        }

        $record->update($data);

        $this->delete($oldImage);

        return $record;
    }

    /**
     * Save only the details for members, and leave the rest of the event as it is.
     */
    public function updateDetails(Event $event, array $data): void
    {
        $event->update($data);
    }

    public function forceDelete($id): bool
    {
        $event = $this->findArchived($id);

        if ($this->isInUse($event)) {
            return false;
        }

        $event->forceDelete();

        $this->delete($event->image_path);

        return true;
    }

    protected function isInUse(Model $record): bool
    {
        return $record->members()->exists();
    }
}
