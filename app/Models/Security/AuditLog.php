<?php

namespace App\Models\Security;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * One line of who did what. Lines are only added: the site has no way to change one,
 * and the signature shows when it was changed in the database.
 */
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
