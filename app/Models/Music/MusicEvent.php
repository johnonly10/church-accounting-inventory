<?php

namespace App\Models\Music;

use App\Models\Concerns\HasSchedule;
use App\Models\Dance\DanceAssignment;
use App\Models\Leader\Event;
use App\Models\Media\MediaAssignment;
use Illuminate\Database\Eloquent\Model;

/**
 * A service that needs music. The dance ministry assigns its dancers to the same record.
 */
class MusicEvent extends Model
{
    use HasSchedule;

    protected $fillable = [
        'event_id',
        'name',
        'starts_at',
        'ends_at',
        'location',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * The event of the church, also after it is archived.
     */
    public function event()
    {
        return $this->belongsTo(Event::class)->withTrashed();
    }

    /**
     * The people on the places of the form. Someone with another part, or a fourth singer, is not on it.
     *
     * @return array<string, MusicAssignment>
     */
    public function team(): array
    {
        $left = $this->assignments()->with('user')->orderBy('id')->get();
        $team = [];

        foreach (MusicAssignment::SLOTS as $slot => $part) {
            $key = $left->search(fn($assignment) => $assignment->part === $part);

            if ($key !== false) {
                $team[$slot] = $left->pull($key);
            }
        }

        return $team;
    }

    /**
     * The rest of the people, who are not on the places of the form.
     */
    public function others()
    {
        return $this->assignments()->with('user')->whereNotIn('id', collect($this->team())->pluck('id'))->get();
    }

    public function lineup()
    {
        return $this->hasMany(MusicLineup::class)->orderBy('position');
    }

    public function assignments()
    {
        return $this->hasMany(MusicAssignment::class);
    }

    public function danceAssignments()
    {
        return $this->hasMany(DanceAssignment::class);
    }

    public function mediaAssignments()
    {
        return $this->hasMany(MediaAssignment::class);
    }

    public function practices()
    {
        return $this->hasMany(MusicPractice::class);
    }
}
