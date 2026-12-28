<?php

namespace App\Models\Music;

use App\Models\Dance\DanceAssignment;
use Illuminate\Database\Eloquent\Model;

/**
 * One song of a music event.
 */
class MusicLineup extends Model
{
    protected $fillable = [
        'song_id',
        'position',
        'song_key',
        'notes',
    ];

    public function musicEvent()
    {
        return $this->belongsTo(MusicEvent::class);
    }

    public function song()
    {
        return $this->belongsTo(Song::class);
    }

    public function danceAssignments()
    {
        return $this->hasMany(DanceAssignment::class);
    }

    public function label(): string
    {
        return $this->song->title . ($this->song_key ? " ({$this->song_key})" : '');
    }
}
