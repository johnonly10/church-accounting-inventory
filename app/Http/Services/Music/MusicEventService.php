<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Leader\Event;
use App\Models\Music\MusicAssignment;
use App\Models\Music\MusicEvent;
use App\Notifications\Dance\DanceAssignmentNotification;
use App\Notifications\Media\MediaAssignmentNotification;
use App\Notifications\Music\MusicAssignmentNotification;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Services that need music. The dance ministry reads the same events.
 */
class MusicEventService
{
    public function __construct(private NotificationSender $sender, private MusicLineupService $lineups, private MusicPracticeService $practices) {}

    public function getPaginatedEvents(Request $request)
    {
        return MusicEvent::withCount(['lineup', 'assignments', 'danceAssignments'])
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('location', 'like', "%{$request->search}%")))
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();
    }

    public function upcoming(int $limit = 5): Collection
    {
        return MusicEvent::upcoming()->withCount(['lineup', 'assignments', 'danceAssignments'])->orderBy('starts_at')->limit($limit)->get();
    }

    public function countUpcoming(): int
    {
        return MusicEvent::upcoming()->count();
    }

    /**
     * How many members serve at each of the next events, for the dashboards.
     *
     * @param  Closure(MusicEvent): int  $serving
     */
    public function servingBars(int $members, Closure $serving): Collection
    {
        return $this->upcoming()->map(function ($event) use ($members, $serving) {
            $count = $serving($event);

            // Someone can still be on an event after leaving the ministry.
            return ['label' => "{$event->name}, {$event->starts_at->format('M j')}", 'total' => $count, 'of' => max($members, $count)];
        });
    }

    /**
     * Coming events that still need something, like their 'lineup' or 'assignments'.
     */
    public function countWithout(string $relation): int
    {
        return MusicEvent::upcoming()->doesntHave($relation)->count();
    }

    /**
     * Events of the church that are not over. The one a music event already has is always there.
     */
    public function churchEvents(?MusicEvent $event = null): Collection
    {
        return Event::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->where('ends_at', '>=', today()))
            ->orWhere('id', $event?->event_id)
            ->orderBy('start_at')
            ->get()
            ->mapWithKeys(fn($item) => [$item->id => "{$item->name} ({$item->start_at->format('M j, Y')})"]);
    }

    /**
     * Save the event with its team, practices and songs. Everyone in the team gets an email
     * about the event and one about the practices.
     */
    public function create(array $data): MusicEvent
    {
        $event = DB::transaction(function () use ($data) {
            $event = MusicEvent::create(Arr::except($data, ['team', 'practices', 'songs']));

            $this->saveTeam($event, array_filter($data['team'] ?? []));
            $this->savePractices($event, $data['practices'] ?? []);
            $this->lineups->save($event, $data['songs'] ?? []);

            return $event;
        });

        $assignments = $event->assignments()->with('user')->get();
        $this->tell($assignments);
        $this->practices->tellTeam($event, $assignments->pluck('user')->unique('id'));

        return $event;
    }

    /**
     * With another time, everyone who serves gets an email, also the dancers and the media team.
     * With other practices, the team gets the new dates. Otherwise only new people get an email.
     */
    public function update(MusicEvent $event, array $data): void
    {
        $before = $event->assignments()->pluck('id');

        $practicesChanged = DB::transaction(function () use ($event, $data) {
            $event->update(Arr::except($data, ['team', 'practices', 'songs']));

            // A part that was not sent stays as it is.
            if (array_key_exists('team', $data)) {
                $this->saveTeam($event, array_filter($data['team'] ?? []));
            }

            if (array_key_exists('songs', $data)) {
                $this->lineups->save($event, $data['songs'] ?? []);
            }

            return array_key_exists('practices', $data) && $this->savePractices($event, $data['practices'] ?? []);
        });

        if ($event->ends_at->isPast()) {
            return;
        }

        if ($event->wasChanged(['starts_at', 'ends_at'])) {
            $this->tell($event->assignments()->with('user')->get());

            foreach ($event->danceAssignments()->with('user')->get()->unique('user_id') as $assignment) {
                $this->sender->send([$assignment->user], new DanceAssignmentNotification($assignment));
            }

            foreach ($event->mediaAssignments()->with('user')->get() as $assignment) {
                $this->sender->send([$assignment->user], new MediaAssignmentNotification($assignment));
            }
        }

        $team = $event->assignments()->with('user')->get();
        $new = $team->whereNotIn('id', $before);

        if (!$event->wasChanged(['starts_at', 'ends_at'])) {
            $this->tell($new);
        }

        $this->practices->tellTeam($event, ($practicesChanged ? $team : $new)->pluck('user')->unique('id'), $practicesChanged);
    }

    /**
     * One email for each person, also with more than one part.
     */
    private function tell(Collection $assignments): void
    {
        foreach ($assignments->unique('user_id') as $assignment) {
            $this->sender->send([$assignment->user], new MusicAssignmentNotification($assignment));
        }
    }

    /**
     * Someone who stays on the same part keeps their record, so they get no new email.
     *
     * @param  array<string, int|string>  $team  user by slot
     */
    private function saveTeam(MusicEvent $event, array $team): void
    {
        $wanted = collect($team)->map(fn($userId, $slot) => MusicAssignment::SLOTS[$slot] . '|' . $userId);

        foreach ($event->team() as $assignment) {
            if (!$wanted->contains("{$assignment->part}|{$assignment->user_id}")) {
                $assignment->delete();
            }
        }

        foreach ($team as $slot => $userId) {
            $event->assignments()->firstOrCreate(['user_id' => $userId, 'part' => MusicAssignment::SLOTS[$slot]]);
        }
    }

    /**
     * A practice that stays keeps its attendance. Returns whether a date, time or place is different.
     */
    private function savePractices(MusicEvent $event, array $practices): bool
    {
        $changed = $event->practices()->whereNotIn('id', array_filter(array_column($practices, 'id')))->delete() > 0;

        foreach ($practices as $row) {
            $practice = $event->practices()->findOrNew($row['id'] ?? null);
            $practice->fill([
                'starts_at' => "{$row['date']} {$row['from']}",
                'ends_at' => "{$row['date']} {$row['to']}",
                'location' => $row['location'],
            ]);
            $changed = $practice->isDirty() || $changed;
            $practice->save();
        }

        return $changed;
    }

    public function delete(MusicEvent $event): void
    {
        $event->delete();
    }
}
