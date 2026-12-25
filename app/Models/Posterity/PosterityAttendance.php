<?php

namespace App\Models\Posterity;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Whether a child came to an event.
 */
class PosterityAttendance extends Model
{
    protected $fillable = [
        'status',
        'marked_by',
    ];

    public static function getStatusOptions(): array
    {
        return [
            'present' => 'Present',
            'absent' => 'Absent',
        ];
    }

    public function statusLabel(): string
    {
        return self::getStatusOptions()[$this->status];
    }

    /**
     * Who marked the child last, and when.
     */
    public function checkedBy(): string
    {
        return 'Checked by ' . ($this->marker->name ?? 'a deleted account') . ', ' . $this->updated_at->format('M j, g:i A');
    }

    public function registration()
    {
        return $this->belongsTo(PosterityRegistration::class, 'posterity_registration_id');
    }

    public function marker()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    public function notifications()
    {
        return $this->hasMany(PosterityAttendanceNotification::class);
    }
}
