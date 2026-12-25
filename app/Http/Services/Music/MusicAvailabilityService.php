<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\AvailabilityService;
use App\Models\Music\MusicEvent;
use Carbon\CarbonInterface;

/**
 * Whether someone can serve at a music event. More than one music assignment at the same event is fine.
 */
class MusicAvailabilityService
{
    public function __construct(private AvailabilityService $availability) {}

    public function conflict(int $userId, MusicEvent $event): ?string
    {
        return $this->availability->conflict($userId, $event->starts_at, $event->ends_at, ['music' => $event->id]);
    }

    /**
     * The people who cannot serve at this time, with the name of what they are assigned to.
     *
     * @param  iterable<int>  $people
     * @param  MusicEvent|null  $event  the event that is being changed: its own team is not busy because of it
     * @return array<int, string>
     */
    public function busy(CarbonInterface $start, CarbonInterface $end, iterable $people, ?MusicEvent $event = null): array
    {
        // Without a new time nothing changes for the people who are already in the team.
        $sameTime = $event && $start->equalTo($event->starts_at) && $end->equalTo($event->ends_at);
        $settled = $sameTime ? $event->assignments()->pluck('user_id') : collect();

        return collect($people)
            ->diff($settled)
            ->mapWithKeys(fn($id) => [(int) $id => $this->availability->conflict((int) $id, $start, $end, $event ? ['music' => $event->id] : [])])
            ->filter()
            ->all();
    }
}
