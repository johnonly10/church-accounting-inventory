<?php

namespace Database\Seeders;

use App\Models\Music\MusicEvent;
use App\Models\Music\Song;
use Database\Seeders\Concerns\SeedsMinistry;
use Illuminate\Database\Seeder;

/**
 * Sample data for the music ministry: the admin, five members, and an event with its team, practices and songs.
 */
class MusicSeeder extends Seeder
{
    use SeedsMinistry;

    public const EVENT = 'Sunday Worship Service';

    public function run(): void
    {
        $parts = ['Drums', 'Guitarist', 'Singer', 'Bassist', 'Pianist'];
        $team = $this->applicants('MUSIC', $this->admin('MUSIC'), 'We are looking for singers and musicians.', $parts);

        // Not the first Sunday, so the practices are never in the past.
        $sunday = now()->addWeek()->next('Sunday');

        $event = MusicEvent::firstOrCreate(['name' => self::EVENT], [
            'starts_at' => $sunday->copy()->setTime(9, 0),
            'ends_at' => $sunday->copy()->setTime(11, 0),
            'location' => 'Main Hall',
        ]);

        if (!$event->wasRecentlyCreated) {
            return;
        }

        foreach ($team as $i => $member) {
            $event->assignments()->create([
                'user_id' => $member->id,
                'part' => $parts[$i],
            ]);
        }

        // The Wednesday and the Friday before.
        foreach ([4, 2] as $days) {
            $event->practices()->create([
                'starts_at' => $sunday->copy()->subDays($days)->setTime(18, 0),
                'ends_at' => $sunday->copy()->subDays($days)->setTime(20, 0),
                'location' => 'Music room',
            ]);
        }

        foreach ([
            ['Way Maker', 'Sinach', 'E'],
            ['Goodness of God', 'Bethel Music', 'G'],
            ['What a Beautiful Name', 'Hillsong Worship', 'D'],
        ] as $i => [$title, $artist, $key]) {
            $event->lineup()->create([
                'song_id' => Song::firstOrCreate(['title' => $title, 'artist' => $artist])->id,
                'position' => $i + 1,
                'song_key' => $key,
            ]);
        }
    }
}
