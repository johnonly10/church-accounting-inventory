<?php

namespace App\Http\Services\Shared\Ministry;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Music\MusicEvent;
use App\Models\Shared\Practice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Practices and who came. The music and dance ministries extend this with their own records.
 */
abstract class PracticeService
{
    public function __construct(protected NotificationSender $sender) {}

    abstract public function role(): string;

    /**
     * @return class-string<Practice>
     */
    abstract protected function model(): string;

    /**
     * The assignments of this ministry to music events.
     */
    abstract protected function assignment(): string;

    abstract protected function notification(Practice $practice): Notification;

    public function getPaginatedPractices(Request $request)
    {
        return $this->model()::with('musicEvent')
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('location', 'like', "%{$request->search}%")
                ->orWhereHas('musicEvent', fn($event) => $event->where('name', 'like', "%{$request->search}%"))))
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();
    }

    public function upcoming(int $limit = 5): Collection
    {
        return $this->model()::upcoming()->with('musicEvent')->orderBy('starts_at')->limit($limit)->get();
    }

    /**
     * Music events to practice for. The one a practice already has is always there.
     */
    public function eventOptions(?Practice $practice = null): Collection
    {
        return MusicEvent::where(fn($query) => $query->upcoming())
            ->orWhere('id', $practice?->music_event_id)
            ->orderBy('starts_at')
            ->get()
            ->mapWithKeys(fn($event) => [$event->id => "{$event->name} ({$event->starts_at->format('M j, Y')})"]);
    }

    /**
     * Who is expected: the people assigned to the event, or the whole ministry when nobody is assigned.
     * Someone who already has an attendance stays in the list.
     */
    public function people(Practice $practice): Collection
    {
        $assigned = $practice->music_event_id
            ? $this->assignment()::where('music_event_id', $practice->music_event_id)->pluck('user_id')
            : collect();

        $expected = $assigned->isNotEmpty() ? User::whereIn('id', $assigned) : User::servingIn($this->role());

        return $expected->orWhereIn('id', $practice->attendances()->pluck('user_id'))->orderBy('name')->get();
    }

    public function create(array $data): Practice
    {
        $practice = $this->model()::create($data);
        $this->tell($practice);

        return $practice;
    }

    /**
     * People get an email only when the time or the place is different.
     */
    public function update(Practice $practice, array $data): Practice
    {
        $practice->update($data);

        if ($practice->wasChanged(['starts_at', 'ends_at', 'location', 'music_event_id'])) {
            $this->tell($practice->load('musicEvent'));
        }

        return $practice;
    }

    /**
     * @param  array<int, ?string>  $attendance  status by user, empty when not marked
     */
    public function saveAttendance(Practice $practice, array $attendance): void
    {
        $expected = $this->people($practice)->modelKeys();

        DB::transaction(function () use ($practice, $attendance, $expected) {
            foreach (array_intersect_key($attendance, array_flip($expected)) as $userId => $status) {
                if ($status) {
                    $practice->attendances()->updateOrCreate(['user_id' => $userId], ['status' => $status]);
                } else {
                    $practice->attendances()->where('user_id', $userId)->delete();
                }
            }
        });
    }

    public function delete(Practice $practice): void
    {
        $practice->delete();
    }

    /**
     * Practices this person is expected at, for their own schedule.
     */
    public function forUser(User $user): Collection
    {
        return $this->model()::upcoming()->with('musicEvent')->orderBy('starts_at')->get()
            ->filter(fn($practice) => $this->people($practice)->contains($user))
            ->values();
    }

    private function tell(Practice $practice): void
    {
        if ($practice->ends_at->isFuture()) {
            $this->sender->send($this->people($practice), $this->notification($practice));
        }
    }
}
