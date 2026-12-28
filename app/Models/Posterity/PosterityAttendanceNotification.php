<?php

namespace App\Models\Posterity;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * One email to a guardian about attendance, and whether it was sent.
 */
class PosterityAttendanceNotification extends Model
{
    protected $fillable = [
        'user_id',
        'attendance_status',
        'state',
        'sent_at',
    ];

    protected $attributes = [
        'state' => 'waiting',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public static function getStateOptions(): array
    {
        return [
            'waiting' => 'Not sent yet',
            'sent' => 'Sent',
            'failed' => 'Could not be sent',
        ];
    }

    public function stateLabel(): string
    {
        return self::getStateOptions()[$this->state];
    }

    public function attendance()
    {
        return $this->belongsTo(PosterityAttendance::class, 'posterity_attendance_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
