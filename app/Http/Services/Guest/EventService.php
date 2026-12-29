<?php

namespace App\Http\Services\Guest;

use App\Http\Services\Notifications\SiteNotifier;
use App\Models\Leader\Event;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Support\Facades\DB;

class EventService
{
    public function __construct(private SiteNotifier $notifier) {}

    // Every event: the next one first, then the past ones a page at a time, the latest first
    public function all(): array
    {
        return [
            'upcoming' => Event::where('ends_at', '>=', now())->orderBy('start_at')->get(),
            'past' => Event::where('ends_at', '<', now())->orderByDesc('start_at')->orderByDesc('id')->paginate(9)->fragment('past'),
        ];
    }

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

    // Returns an error message, or null when it worked
    public function join(Event $event, User $user): ?string
    {
        return DB::transaction(function () use ($event, $user) {
            // Locked, so two members cannot take the last place together
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if ($event->members()->whereKey($user->id)->exists()) {
                return null;
            }

            if ($reason = $event->closedReason()) {
                return $reason;
            }

            $event->members()->attach($user->id);
            $this->notifier->tell([$user], new Notice('event', "You joined {$event->name}", "{$event->schedule()}, {$event->location}. We look forward to seeing you!", route('events.show', $event->slug, false), "event.{$event->id}.mine", 'success', true));
            $this->tellLeaders($event, "{$user->name} joined.");

            return null;
        });
    }

    // Returns an error message, or null when it worked
    public function leave(Event $event, User $user): ?string
    {
        if ($event->start_at->isPast()) {
            return 'This event has already started, so it stays in your events.';
        }

        if ($event->members()->detach($user->id)) {
            $this->tellLeaders($event, "{$user->name} cannot come anymore.");
        }

        return null;
    }

    private function tellLeaders(Event $event, string $text): void
    {
        $count = $event->members()->count();

        $this->notifier->tellPermission('events.notify', new Notice('event', "Registrations for {$event->name}",
            $text . ' ' . ($count === 1 ? '1 person is' : "{$count} people are") . ' coming now.', route('leader.events.show', $event, false), "event.{$event->id}.registrations"));
    }
}
