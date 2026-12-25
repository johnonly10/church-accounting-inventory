<?php

namespace App\Http\Services\Music;

use App\Models\Music\MusicEvent;
use App\Models\Music\Song;
use Illuminate\Support\Facades\DB;

class MusicLineupService
{
    /**
     * Save the songs of an event in this order. A song that stays keeps its record,
     * because dancers can be assigned to it.
     */
    public function save(MusicEvent $event, array $songs): void
    {
        DB::transaction(function () use ($event, $songs) {
            $event->lineup()->whereNotIn('id', array_filter(array_column($songs, 'id')))->delete();

            foreach (array_values($songs) as $position => $row) {
                $event->lineup()->updateOrCreate(['id' => $row['id'] ?? null], [
                    'song_id' => $this->song($row)->id,
                    'position' => $position + 1,
                    'song_key' => $row['song_key'] ?? null,
                    'notes' => $row['notes'] ?? null,
                ]);
            }
        });
    }

    /**
     * Songs already used, to suggest while typing.
     */
    public function songs()
    {
        return Song::orderBy('title')->get(['title', 'artist', 'link']);
    }

    /**
     * The same title and artist is the same song, so it is not saved twice.
     */
    private function song(array $row): Song
    {
        $song = Song::firstOrCreate(['title' => trim($row['title']), 'artist' => $row['artist'] ?? null]);

        if (!empty($row['link']) && $row['link'] !== $song->link) {
            $song->update(['link' => $row['link']]);
        }

        return $song;
    }
}
