<?php

namespace Database\Seeders;

use App\Models\Dance\DanceChoreography;
use App\Models\Dance\DancePractice;
use App\Models\Music\MusicEvent;
use Database\Seeders\Concerns\SeedsMinistry;
use Illuminate\Database\Seeder;

/**
 * Sample data for the dance ministry: the admin, five members, and dancers for the first song of the music event.
 */
class DanceSeeder extends Seeder
{
    use SeedsMinistry;

    public function run(): void
    {
        $dancers = $this->applicants('DANCE', $this->admin('DANCE'), 'No experience needed. We teach you.');

        // Dancers serve at the events of the music ministry, so that sample data comes first.
        $this->callOnce(MusicSeeder::class);
        $event = MusicEvent::where('name', MusicSeeder::EVENT)->first();
        $song = $event->lineup()->first();

        if (!$song || $event->danceAssignments()->exists()) {
            return;
        }

        $choreography = DanceChoreography::firstOrCreate(['song_id' => $song->song_id, 'name' => 'Flags']);

        foreach ($dancers as $i => $dancer) {
            $event->danceAssignments()->create([
                'user_id' => $dancer->id,
                'music_lineup_id' => $song->id,
                'dance_choreography_id' => $choreography->id,
            ]);
        }

        DancePractice::create([
            'music_event_id' => $event->id,
            'starts_at' => $event->starts_at->copy()->subDay()->setTime(15, 0),
            'ends_at' => $event->starts_at->copy()->subDay()->setTime(17, 0),
            'location' => 'Main Hall',
        ]);
    }
}
