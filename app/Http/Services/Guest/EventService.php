<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EventService
{
    /**
     * Every event: the next one first, then the past ones a page at a time, the latest first.
     */
    public function all(): array
    {
        return [
            'upcoming' => Event::where('ends_at', '>=', now())->orderBy('start_at')->get(),
            'past' => Event::where('ends_at', '<', now())->orderByDesc('start_at')->orderByDesc('id')->paginate(9)->fragment('past'),
        ];
    }

    /**
     * Everything on the page of one event.
     */
    public function details(Event $event, ?User $user): array
    {
        return [
            'event' => $event,
            'joined' => $user !== null && $event->members()->whereKey($user->id)->exists(),
            'joinedCount' => $event->members()->count(),
            'placesLeft' => $event->placesLeft(),
            'closedReason' => $event->closedReason(),
        ];
    }

    /**
     * Returns why the member could not join, or null when it worked.
     */
    public function join(Event $event, User $user): ?string
    {
        return DB::transaction(function () use ($event, $user) {
            // Locked, so two members cannot take the last place together.
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if ($event->members()->whereKey($user->id)->exists()) {
                return null;
            }

            if ($reason = $event->closedReason()) {
                return $reason;
            }

            $event->members()->attach($user->id);

            return null;
        });
    }

    /**
     * Returns why the member could not leave, or null when it worked.
     */
    public function leave(Event $event, User $user): ?string
    {
        if ($event->start_at->isPast()) {
            return 'This event has already started, so it stays in your events.';
        }

        $event->members()->detach($user->id);

        return null;
    }
}
