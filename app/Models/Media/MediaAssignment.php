<?php

namespace App\Models\Media;

use App\Models\Concerns\IsAssignment;
use App\Models\Leader\Event;
use App\Models\Music\MusicEvent;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * Who does the camera, sound or slides, at an event on the website or at a service of the music ministry.
 */
class MediaAssignment extends Model
{
    use IsAssignment;

    protected $fillable = [
        'event_id',
        'music_event_id',
        'user_id',
        'duty',
        'notes',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class)->withTrashed();
    }

    public function musicEvent()
    {
        return $this->belongsTo(MusicEvent::class);
    }

    /**
     * What the person serves at. Both kinds have a name, a location, ends_at and schedule().
     */
    public function occasion(): Event|MusicEvent
    {
        return $this->musicEvent ?? $this->event;
    }

    public function startsAt(): CarbonInterface
    {
        return $this->musicEvent?->starts_at ?? $this->event->start_at;
    }
}
