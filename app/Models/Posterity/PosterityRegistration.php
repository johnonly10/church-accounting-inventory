<?php

namespace App\Models\Posterity;

use Illuminate\Database\Eloquent\Model;

/**
 * A child at an event.
 */
class PosterityRegistration extends Model
{
    protected $fillable = [
        'posterity_participant_id',
        'status',
    ];

    protected $attributes = [
        'status' => 'registered',
    ];

    public static function getStatusOptions(): array
    {
        return [
            'registered' => 'Registered',
            'cancelled' => 'Cancelled',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'registered');
    }

    public function event()
    {
        return $this->belongsTo(PosterityEvent::class, 'posterity_event_id');
    }

    public function participant()
    {
        return $this->belongsTo(PosterityParticipant::class, 'posterity_participant_id');
    }

    public function consent()
    {
        return $this->hasOne(PosterityConsent::class);
    }

    public function attendance()
    {
        return $this->hasOne(PosterityAttendance::class);
    }
}
