<?php

namespace App\Models\Dance;

use App\Models\Music\Song;
use Illuminate\Database\Eloquent\Model;

/**
 * A dance for a song. It can be used again when the song returns in another lineup.
 */
class DanceChoreography extends Model
{
    protected $fillable = [
        'song_id',
        'name',
        'video_link',
    ];

    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}
