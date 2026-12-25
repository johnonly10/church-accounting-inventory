<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\AvailabilityService;
use App\Models\Music\MusicEvent;

/**
 * Whether someone can serve at a music event. More than one dance assignment at the same event is fine.
 */
class DanceAvailabilityService
{
    public function __construct(private AvailabilityService $availability) {}

    public function conflict(int $userId, MusicEvent $event): ?string
    {
        return $this->availability->conflict($userId, $event->starts_at, $event->ends_at, ['dance' => $event->id]);
    }
}
