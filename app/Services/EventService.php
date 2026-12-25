<?php

namespace App\Services;

use App\Models\Event;
use App\Support\PublicImage;
use Illuminate\Http\Request;

class EventService
{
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

    public function upload($image): string
    {
        return PublicImage::store($image, 'Images/Events');
    }

    /**
     * Remove a picture that no event uses any more. Older events can share one picture.
     */
    public function delete(?string $imagePath): void
    {
        if ($imagePath && !Event::withTrashed()->where('image_path', $imagePath)->exists()) {
            PublicImage::delete($imagePath);
        }
    }
}
