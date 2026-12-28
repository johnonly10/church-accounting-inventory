<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Posterity\PosterityEvent;
use App\Notifications\Posterity\PosterityRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PosterityEventService
{
    public function __construct(private NotificationSender $sender) {}

    public function getPaginatedEvents(Request $request)
    {
        return PosterityEvent::withCount(['registrations' => fn($query) => $query->active()])
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('location', 'like', "%{$request->search}%")))
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();
    }

    public function upcoming(int $limit = 5): Collection
    {
        return PosterityEvent::upcoming()
            ->withCount(['registrations' => fn($query) => $query->active()])
            ->orderBy('starts_at')
            ->limit($limit)
            ->get();
    }

    public function countUpcoming(): int
    {
        return PosterityEvent::upcoming()->count();
    }

    /**
     * How many of the registered children came to each of the last events.
     */
    public function attendanceBars(int $limit = 5): Collection
    {
        return PosterityEvent::where('starts_at', '<', now())
            ->whereHas('registrations', fn($query) => $query->active())
            ->withCount([
                'registrations' => fn($query) => $query->active(),
                'registrations as present_count' => fn($query) => $query->active()->whereHas('attendance', fn($mark) => $mark->where('status', 'present')),
            ])
            ->orderByDesc('starts_at')
            ->limit($limit)
            ->get()
            ->map(fn($event) => [
                'label' => "{$event->name}, {$event->starts_at->format('M j')}",
                'total' => $event->present_count,
                'of' => $event->registrations_count,
            ]);
    }

    /**
     * Events that guardians can see.
     */
    public function open(): Collection
    {
        return PosterityEvent::where('is_open', true)->where('starts_at', '>', now())->orderBy('starts_at')->get();
    }

    public function create(array $data): PosterityEvent
    {
        return PosterityEvent::create($data);
    }

    /**
     * Guardians get an email when the time or the place is different.
     */
    public function update(PosterityEvent $event, array $data): void
    {
        $event->update($data);

        if ($event->wasChanged(['starts_at', 'ends_at', 'location']) && $event->ends_at->isFuture()) {
            foreach ($event->registrations()->active()->with(['participant.guardian', 'consent'])->get() as $registration) {
                $this->sender->send([$registration->participant->guardian], new PosterityRegistrationNotification($registration, true));
            }
        }
    }

    /**
     * An event with registrations stays, because consent and attendance belong to it.
     */
    public function delete(PosterityEvent $event): ?string
    {
        if ($event->registrations()->exists()) {
            return 'Children were registered for this event, so it cannot be deleted. Close the registration instead.';
        }

        $event->delete();

        return null;
    }
}
