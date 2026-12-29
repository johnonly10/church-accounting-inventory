<?php

namespace App\Models\Shared;

use App\Casts\EncryptedText;
use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

// A member who asks to join a ministry
class MinistryApplication extends Model
{
    // Applications that still wait for an answer
    public const ACTIVE = ['pending', 'interview'];

    // Roles whose ministry has interviews but no tryouts. STAFF is the Finance Ministry
    private const NO_TRYOUT = ['STAFF'];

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

    // With a role: only what the ministry of that role uses
    public static function getStatusOptions(?string $role = null): array
    {
        return [
            'pending' => 'Waiting for review',
            'interview' => self::interviewTitle($role) . ' set',
            'accepted' => 'Accepted',
            'declined' => 'Not accepted',
            'withdrawn' => 'Cancelled by member',
        ];
    }

    public static function getInterviewOptions(?string $role = null): array
    {
        return ['interview' => 'Interview'] + (in_array($role, self::NO_TRYOUT, true) ? [] : ['tryout' => 'Tryout']);
    }

    // "Interview or tryout", or only "Interview"
    public static function interviewTitle(?string $role = null): string
    {
        return ucfirst(strtolower(implode(' or ', self::getInterviewOptions($role))));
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
