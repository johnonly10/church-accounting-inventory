<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\AvailabilityService;
use App\Models\Music\MusicEvent;
use Carbon\CarbonInterface;

// Several assignments at the same event are fine
class MusicAvailabilityService
{
    public function __construct(private AvailabilityService $availability) {}

    public function conflict(int $userId, MusicEvent $event): ?string
    {
        return $this->availability->conflict($userId, $event->starts_at, $event->ends_at, ['music' => $event->id]);
    }

    // The people who cannot serve at this time, with the name of what they are assigned to
    public function busy(CarbonInterface $start, CarbonInterface $end, iterable $people, ?MusicEvent $event = null): array
    {
        // Without a new time nothing changes for the people who are already in the team
        $sameTime = $event && $start->equalTo($event->starts_at) && $end->equalTo($event->ends_at);
        $settled = $sameTime ? $event->assignments()->pluck('user_id') : collect();

        return collect($people)
            ->diff($settled)
            ->mapWithKeys(fn($id) => [(int) $id => $this->availability->conflict((int) $id, $start, $end, $event ? ['music' => $event->id] : [])])
            ->filter()
            ->all();
    }
}
