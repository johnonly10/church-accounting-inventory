<?php

namespace App\Http\Services\Shared;

use App\Models\Dance\DanceAssignment;
use App\Models\Media\MediaAssignment;
use App\Models\Music\MusicAssignment;
use App\Models\Ushering\SeatingPlan;
use Carbon\CarbonInterface;

/**
 * Whether a person already serves somewhere at a certain time, in any ministry.
 */
class AvailabilityService
{
    /**
     * The name of what the person is already assigned to, or null when they are free.
     *
     * @param  array<string, int>  $ignore  event id by ministry, for more than one task at the same event
     */
    public function conflict(int $userId, CarbonInterface $start, CarbonInterface $end, array $ignore = []): ?string
    {
        $overlaps = fn($event) => $event->where('starts_at', '<', $end)->where('ends_at', '>', $start);

        foreach (['music' => MusicAssignment::class, 'dance' => DanceAssignment::class] as $ministry => $model) {
            $assignment = $model::where('user_id', $userId)
                ->when($ignore[$ministry] ?? null, fn($query, $id) => $query->where('music_event_id', '!=', $id))
                ->whereHas('musicEvent', $overlaps)
                ->first();

            if ($assignment) {
                return $assignment->musicEvent->name;
            }
        }

        $media = MediaAssignment::where('user_id', $userId)
            ->when($ignore['media'] ?? null, fn($query, $id) => $query->where(fn($q) => $q->whereNull('event_id')->orWhere('event_id', '!=', $id)))
            ->when($ignore['media_service'] ?? null, fn($query, $id) => $query->where(fn($q) => $q->whereNull('music_event_id')->orWhere('music_event_id', '!=', $id)))
            ->where(fn($query) => $query
                ->whereHas('event', fn($event) => $event->where('start_at', '<', $end)->where('ends_at', '>', $start))
                ->orWhereHas('musicEvent', $overlaps))
            ->first();

        if ($media) {
            return $media->occasion()->name;
        }

        return SeatingPlan::whereHas('facilitators', fn($query) => $query->where('user_id', $userId))
            ->where('starts_at', '<', $end)
            ->whereRaw('COALESCE(ends_at, starts_at) >= ?', [$start])
            ->value('name');
    }
}
