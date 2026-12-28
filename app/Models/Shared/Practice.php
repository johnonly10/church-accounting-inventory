<?php

namespace App\Models\Shared;

use App\Models\Concerns\HasSchedule;
use App\Models\Music\MusicEvent;
use Illuminate\Database\Eloquent\Model;

/**
 * A practice of a ministry. It can prepare for a music event.
 */
abstract class Practice extends Model
{
    use HasSchedule;

    protected $fillable = [
        'music_event_id',
        'starts_at',
        'ends_at',
        'location',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public static function getAttendanceOptions(): array
    {
        return [
            'present' => 'Present',
            'absent' => 'Absent',
            'excused' => 'Excused',
        ];
    }

    abstract public function attendances();

    public function musicEvent()
    {
        return $this->belongsTo(MusicEvent::class);
    }

    public function title(): string
    {
        return 'Practice' . ($this->musicEvent ? ' for ' . $this->musicEvent->name : '');
    }

    /**
     * Opens Google Calendar with this practice filled in. The person only has to press Save.
     */
    public function googleCalendarUrl(string $ministry, string $details = ''): string
    {
        return 'https://calendar.google.com/calendar/render?' . http_build_query(array_filter([
            'action' => 'TEMPLATE',
            'text' => "{$ministry} " . lcfirst($this->title()),
            'dates' => $this->starts_at->format('Ymd\THis') . '/' . $this->ends_at->format('Ymd\THis'),
            'ctz' => config('app.timezone'),
            'location' => $this->location,
            'details' => trim("{$details}\n{$this->notes}"),
        ]), '', '&', PHP_QUERY_RFC3986);
    }
}
