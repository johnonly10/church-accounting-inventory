<?php

namespace App\Models\Shared;

use App\Casts\EncryptedText;
use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * A member who asks to join a ministry.
 */
class MinistryApplication extends Model
{
    /**
     * Applications that still wait for an answer.
     */
    public const ACTIVE = ['pending', 'interview'];

    protected $fillable = [
        'ministry_id',
        'user_id',
        'part',
        'contact_number',
        'reason',
        'experience',
        'status',
        'interview_type',
        'interview_at',
        'interview_place',
        'interviewer_id',
        'reply',
        'decided_by',
        'decided_at',
    ];

    protected $attributes = [
        'status' => 'pending',
        'interview_type' => 'interview',
    ];

    protected $casts = [
        'contact_number' => EncryptedText::class,
        'interview_at' => 'datetime',
        'decided_at' => 'datetime',
    ];

    public static function getStatusOptions(): array
    {
        return [
            'pending' => 'Waiting for review',
            'interview' => 'Interview or tryout set',
            'accepted' => 'Accepted',
            'declined' => 'Not accepted',
            'withdrawn' => 'Cancelled by member',
        ];
    }

    public static function getInterviewOptions(): array
    {
        return [
            'interview' => 'Interview',
            'tryout' => 'Tryout',
        ];
    }

    public function interviewLabel(): string
    {
        return self::getInterviewOptions()[$this->interview_type];
    }

    public function statusLabel(): string
    {
        if ($this->status === 'interview') {
            return $this->interviewLabel() . ' set';
        }

        return self::getStatusOptions()[$this->status];
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE, true);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', self::ACTIVE);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ministry()
    {
        return $this->belongsTo(Ministry::class)->withTrashed();
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
