<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\Event;
use App\Models\Leader\Image;
use App\Models\Leader\PepsolName;

class HomeService
{
    public function data(): array
    {
        return [
            'logo' => Image::where('type', 'logo')->where('is_active', true)->first(),
            'events' => Event::orderBy('start_at')->get(),
            'pepsolNames' => PepsolName::withCount(['lessons' => fn($query) => $query->published()])
                ->having('lessons_count', '>', 0)
                ->orderBy('name')
                ->get(),
        ];
    }
}
