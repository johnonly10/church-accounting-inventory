<?php

namespace App\Models\Posterity;

use App\Models\Concerns\HasSchedule;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * An activity for children. Parents and guardians register their children for it.
 */
class PosterityEvent extends Model
{
    use HasSchedule;

    protected $fillable = [
        'name',
        'description',
        'starts_at',
        'ends_at',
        'location',
        'min_age',
        'max_age',
        'capacity',
        'is_open',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'min_age' => 'integer',
        'max_age' => 'integer',
        'capacity' => 'integer',
        'is_open' => 'boolean',
    ];

    public function registrations()
    {
        return $this->hasMany(PosterityRegistration::class);
    }

    public function placesLeft(): ?int
    {
        return $this->capacity === null ? null : max(0, $this->capacity - $this->registrations()->active()->count());
    }

    /**
     * Why nobody can register now, or null while registration is open.
     */
    public function closedReason(): ?string
    {
        return match (true) {
            $this->starts_at->isPast() => 'This event has already started.',
            !$this->is_open => 'Registration is closed right now.',
            $this->placesLeft() === 0 => 'This event is full.',
            default => null,
        };
    }

    public function ageLabel(): string
    {
        return match (true) {
            $this->min_age !== null && $this->max_age !== null => "Ages {$this->min_age} to {$this->max_age}",
            $this->min_age !== null => "Ages {$this->min_age} and up",
            $this->max_age !== null => "Up to age {$this->max_age}",
            default => 'All ages',
        };
    }

    /**
     * Whether a child has the right age on the day of the event.
     */
    public function accepts(CarbonInterface $birthdate): bool
    {
        $age = (int) $birthdate->diffInYears($this->starts_at);

        return $age >= ($this->min_age ?? 0) && $age <= ($this->max_age ?? PHP_INT_MAX);
    }

    /**
     * Attendance starts on the day of the event, so no parent gets an email too early.
     */
    public function takesAttendance(): bool
    {
        return $this->starts_at->copy()->startOfDay()->isPast();
    }
}
