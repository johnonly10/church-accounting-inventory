<?php

namespace App\Models\Security;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use LogicException;

// Logs are only added, never changed. The signature shows if someone edited one
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = [
        'login' => 'Signed in',
        'login.failed' => 'Sign-in failed',
        'login.locked' => 'Sign-in stopped after too many tries',
        'logout' => 'Signed out',
        'account.registered' => 'Account made',
        'account.google_linked' => 'Unchecked account taken over by its Google owner',
        'email.verified' => 'Email address checked',
        'password.reset' => 'Password reset by email',
        'two_factor.enabled' => 'Two-step sign-in turned on',
        'two_factor.disabled' => 'Two-step sign-in turned off',
        'two_factor.failed' => 'Wrong two-step code',
        'two_factor.recovery_used' => 'Recovery code used',
        'access.denied' => 'Refused page',
        'upload.refused' => 'Unsafe file refused',
        'created' => 'Added',
        'updated' => 'Changed',
        'deleted' => 'Deleted',
        'restored' => 'Restored',
        'role.changed' => 'Role changed',
        'password.changed' => 'Password changed',
        'application.decided' => 'Application answered',
        'viewed' => 'Opened a sensitive record',
        'exported' => 'Report opened or downloaded',
        'consent.given' => 'Privacy agreement given',
        'privacy.exported' => 'Personal data given to its owner',
        'privacy.erased' => 'Personal data erased',
        'retention.deleted' => 'Old records deleted',
        'ticket.created' => 'Support ticket sent',
        'ticket.assigned' => 'Support ticket assigned',
        'ticket.priority' => 'Support ticket priority changed',
        'ticket.status' => 'Support ticket status changed',
        'ticket.note' => 'Internal note on a support ticket',
    ];

    protected $fillable = ['action', 'user_id', 'role', 'subject_type', 'subject_id', 'details', 'ip_address', 'reference', 'created_at'];

    protected $casts = ['details' => 'array', 'created_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn(self $log) => $log->signature = $log->sign());
        static::updating(fn() => throw new LogicException('The audit log cannot be changed.'));
        static::deleting(fn() => throw new LogicException('The audit log cannot be deleted.'));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Only for lines about an account, such as a failed sign-in
    public function account()
    {
        return $this->belongsTo(User::class, 'subject_id');
    }

    // Who did it, or whose account it was when nobody was signed in
    public function person(): ?User
    {
        return $this->user ?? ($this->subject_type === 'User' ? $this->account : null);
    }

    public function outcome(): string
    {
        return match ($this->action) {
            'login.failed', 'two_factor.failed' => 'Failed',
            'login.locked', 'access.denied', 'upload.refused' => 'Blocked',
            default => 'Success',
        };
    }

    public function label(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }

    public function isIntact(): bool
    {
        return hash_equals($this->sign(), (string) $this->signature);
    }

    private function sign(): string
    {
        $row = $this->getAttributes();
        $values = array_map(fn($name) => (string) ($row[$name] ?? ''), array_diff($this->fillable, ['created_at']));

        return hash_hmac('sha256', json_encode([...array_values($values), $this->created_at?->format('Y-m-d H:i:s')]), 'audit' . config('app.key'));
    }
}
