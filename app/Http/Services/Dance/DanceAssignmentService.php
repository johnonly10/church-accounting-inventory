<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Dance\DanceAssignment;
use App\Models\Dance\DanceChoreography;
use App\Models\Music\MusicEvent;
use App\Models\Music\MusicLineup;
use App\Models\User;
use App\Notifications\Dance\DanceAssignmentNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Dancers at the events and songs of the music ministry.
 */
class DanceAssignmentService
{
    public function __construct(
        private DanceAvailabilityService $availability,
        private NotificationSender $sender,
    ) {}

    /**
     * Assign any number of people to a song, or to the whole event. Who cannot be assigned is left out.
     *
     * @return array{int, array<int, string>}  how many were assigned, and why the others were not
     */
    public function assign(MusicEvent $event, array $data): array
    {
        $song = $data['music_lineup_id'] ?? null;
        $already = $event->danceAssignments()->where('music_lineup_id', $song)->pluck('user_id');
        $free = collect();
        $problems = [];

        foreach (User::whereIn('id', $data['people'])->orderBy('name')->get() as $person) {
            if ($already->contains($person->id)) {
                $problems[] = "{$person->name} is already assigned to this.";
            } elseif ($conflict = $this->availability->conflict($person->id, $event)) {
                $problems[] = "{$person->name} is already assigned to {$conflict} at this time.";
            } else {
                $free->push($person);
            }
        }

        if ($free->isEmpty()) {
            return [0, $problems];
        }

        $assignments = DB::transaction(function () use ($event, $data, $song, $free) {
            $choreography = $this->choreography($data)?->id;

            return $free->map(fn($person) => $event->danceAssignments()->create([
                'user_id' => $person->id,
                'music_lineup_id' => $song,
                'dance_choreography_id' => $choreography,
            ])->setRelation('user', $person));
        });

        foreach ($assignments as $assignment) {
            $this->sender->send([$assignment->user], new DanceAssignmentNotification($assignment));
        }

        return [$assignments->count(), $problems];
    }

    /**
     * Who cannot come to an event because they serve somewhere else at that time.
     *
     * @param  iterable<int>  $people
     * @return Collection<int, string>  what they serve at, by user
     */
    public function busy(MusicEvent $event, iterable $people): Collection
    {
        return collect($people)->mapWithKeys(fn($id) => [$id => $this->availability->conflict($id, $event)])->filter();
    }

    public function update(DanceAssignment $assignment, array $data): ?string
    {
        $song = $data['music_lineup_id'] ?? null;

        $taken = DanceAssignment::where('music_event_id', $assignment->music_event_id)
            ->where('user_id', $assignment->user_id)
            ->where('music_lineup_id', $song)
            ->whereKeyNot($assignment->id)
            ->exists();

        if ($taken) {
            return 'This person is already assigned to this song.';
        }

        DB::transaction(fn() => $assignment->update([
            'music_lineup_id' => $song,
            'dance_choreography_id' => $this->choreography($data)?->id,
        ]));

        return null;
    }

    public function remove(DanceAssignment $assignment): void
    {
        $assignment->delete();
    }

    /**
     * A choreography belongs to a song, so without a song there is none.
     */
    private function choreography(array $data): ?DanceChoreography
    {
        if (empty($data['music_lineup_id']) || empty($data['choreography'])) {
            return null;
        }

        $choreography = DanceChoreography::firstOrCreate([
            'song_id' => MusicLineup::findOrFail($data['music_lineup_id'])->song_id,
            'name' => $data['choreography'],
        ]);

        if (!empty($data['video_link'])) {
            $choreography->update(['video_link' => $data['video_link']]);
        }

        return $choreography;
    }
}
