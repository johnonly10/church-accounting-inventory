<?php

namespace App\Models\Leader;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'image_path',
        'start_at',
        'ends_at',
        'location',
        'audience',
        'speaker',
        'program',
        'reminders',
        'fee',
        'capacity',
        'join_until',
        'contact_person',
        'contact_number',
    ];

    /**
     * What members need to know before they join. All of it is optional.
     */
    public const DETAILS = [
        'audience', 'speaker', 'program', 'reminders', 'fee', 'capacity', 'join_until', 'contact_person', 'contact_number',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'ends_at'  => 'datetime',
        'join_until' => 'datetime',
        'fee' => 'decimal:2',
        'capacity' => 'integer',
    ];

    public function filledDetails(): int
    {
        return count(array_filter(self::DETAILS, fn($detail) => filled($this->{$detail})));
    }

    /**
     * The members who joined.
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'event_registrations')->withTimestamps();
    }

    /**
     * The date and time in words. The end shows its date only when it is on another day.
     */
    public function schedule(): string
    {
        $end = $this->ends_at->isSameDay($this->start_at) ? 'g:i A' : 'F j, Y, g:i A';

        return $this->start_at->format('l, F j, Y, g:i A') . ' to ' . $this->ends_at->format($end);
    }

    public function placesLeft(): ?int
    {
        return $this->capacity === null ? null : max(0, $this->capacity - $this->members()->count());
    }

    /**
     * Why nobody can join any more, or null while joining is open.
     */
    public function closedReason(): ?string
    {
        return match (true) {
            $this->ends_at->isPast() => 'This event has ended.',
            (bool) $this->join_until?->isPast() => 'Joining closed on ' . $this->join_until->format('F j, Y, g:i A') . '.',
            $this->placesLeft() === 0 => 'This event is full.',
            default => null,
        };
    }
}
