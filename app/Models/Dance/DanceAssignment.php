<?php

namespace App\Models\Dance;

use App\Models\Concerns\IsAssignment;
use App\Models\Music\MusicEvent;
use App\Models\Music\MusicLineup;
use Illuminate\Database\Eloquent\Model;

/**
 * Who dances at a music event, and on which song of its lineup.
 */
class DanceAssignment extends Model
{
    use IsAssignment;

    protected $fillable = [
        'music_lineup_id',
        'dance_choreography_id',
        'user_id',
    ];

    public function musicEvent()
    {
        return $this->belongsTo(MusicEvent::class);
    }

    public function lineup()
    {
        return $this->belongsTo(MusicLineup::class, 'music_lineup_id');
    }

    public function choreography()
    {
        return $this->belongsTo(DanceChoreography::class, 'dance_choreography_id');
    }
}
