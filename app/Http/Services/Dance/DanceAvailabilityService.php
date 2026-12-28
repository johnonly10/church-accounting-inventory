<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\AvailabilityService;
use App\Models\Music\MusicEvent;

// Several assignments at the same event are fine
class DanceAvailabilityService
{
    public function __construct(private AvailabilityService $availability) {}

    public function conflict(int $userId, MusicEvent $event): ?string
    {
        return $this->availability->conflict($userId, $event->starts_at, $event->ends_at, ['dance' => $event->id]);
    }
}
