<?php

namespace App\Http\Services\Media;

use App\Http\Services\Shared\AvailabilityService;
use App\Http\Services\Shared\NotificationSender;
use App\Models\Leader\Event;
use App\Models\Media\MediaAssignment;
use App\Models\Music\MusicEvent;
use App\Notifications\Media\MediaAssignmentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MediaAssignmentService
{
    public const DUTIES = ['Camera', 'Sound', 'Lights', 'Slides', 'Livestream', 'Photos'];

    private ?Collection $counts = null;

    public function __construct(
        private AvailabilityService $availability,
        private NotificationSender $sender,
    ) {}

    public function getPaginatedAssignments(Request $request)
    {
        return MediaAssignment::with(['event', 'musicEvent', 'user'])
            ->leftJoin('events', 'events.id', '=', 'media_assignments.event_id')
            ->leftJoin('music_events', 'music_events.id', '=', 'media_assignments.music_event_id')
            ->select('media_assignments.*')
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('events.name', 'like', "%{$request->search}%")
                ->orWhere('music_events.name', 'like', "%{$request->search}%")
                ->orWhere('duty', 'like', "%{$request->search}%")
                ->orWhereHas('user', fn($user) => $user->where('name', 'like', "%{$request->search}%"))))
            ->orderByRaw('COALESCE(music_events.starts_at, events.start_at) DESC')
            ->orderBy('media_assignments.id')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Events that are not over, for the lists on forms. The current one is always there.
     */
    public function eventOptions(?int $current = null): Collection
    {
        return Event::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->where('ends_at', '>=', today()))
            ->orWhere('id', $current)
            ->orderBy('start_at')
            ->get()
            ->mapWithKeys(fn($event) => [$event->id => "{$event->name} ({$event->start_at->format('M j, Y')})"]);
    }

    /**
     * Services of the music ministry and events on the website, for the form of an assignment.
     * A service that belongs to an event on the website is there once, as that event.
     */
    public function occasionOptions(?MediaAssignment $assignment = null): Collection
    {
        return MusicEvent::where(fn($query) => $query->upcoming()->whereNull('event_id'))
            ->orWhere('id', $assignment?->music_event_id)
            ->orderBy('starts_at')
            ->get()
            ->mapWithKeys(fn($event) => ["service-{$event->id}" => "{$event->name} ({$event->starts_at->format('M j, Y')})"])
            ->union($this->eventOptions($assignment?->event_id));
    }

    /**
     * Returns why the person cannot be assigned, or null when it is saved.
     */
    public function create(array $data): ?string
    {
        if ($problem = $this->problem($data)) {
            return $problem;
        }

        $this->tell(MediaAssignment::create($data));

        return null;
    }

    /**
     * People get an email only when the person or the event is another one.
     */
    public function update(MediaAssignment $assignment, array $data): ?string
    {
        if ($problem = $this->problem($data)) {
            return $problem;
        }

        $assignment->fill($data);
        $isNew = $assignment->isDirty(['user_id', 'event_id', 'music_event_id']);
        $assignment->save();

        if ($isNew) {
            $this->tell($assignment->load(['user', 'event', 'musicEvent']));
        }

        return null;
    }

    public function delete(MediaAssignment $assignment): void
    {
        $assignment->delete();
    }

    /**
     * How many people serve. A service that belongs to an event on the website has its media team there.
     */
    public function countFor(MusicEvent $service): int
    {
        // Read once for the whole page, not once for every service.
        $this->counts ??= MediaAssignment::toBase()
            ->selectRaw('event_id, music_event_id, COUNT(DISTINCT user_id) AS people')
            ->groupBy('event_id', 'music_event_id')
            ->get();
        $column = $service->event_id ? 'event_id' : 'music_event_id';

        return (int) $this->counts->firstWhere($column, $service->event_id ?? $service->id)?->people;
    }

    public function countServicesWithoutTeam(): int
    {
        return MusicEvent::upcoming()->get()->filter(fn($service) => $this->countFor($service) === 0)->count();
    }

    private function problem(array $data): ?string
    {
        // Not saved, only to read when it is.
        $assignment = new MediaAssignment($data);
        $conflict = $this->availability->conflict((int) $data['user_id'], $assignment->startsAt(), $assignment->occasion()->ends_at, array_filter([
            'media' => $assignment->event_id,
            'media_service' => $assignment->music_event_id,
        ]));

        return $conflict ? 'This person is already assigned to ' . $conflict . ' at this time.' : null;
    }

    private function tell(MediaAssignment $assignment): void
    {
        if ($assignment->occasion()->ends_at->isFuture()) {
            $this->sender->send([$assignment->user], new MediaAssignmentNotification($assignment));
        }
    }
}
