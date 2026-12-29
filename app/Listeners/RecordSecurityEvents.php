<?php

namespace App\Listeners;

use App\Http\Services\Security\AuditLogger;
use App\Http\Services\Security\SecurityAlertService;
use App\Models\Security\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Events\Dispatcher;
use Laravel\Fortify\Events\RecoveryCodeReplaced;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;

// Puts everything around signing in into the audit log, and warns people when it looks wrong
class RecordSecurityEvents
{
    public function __construct(private AuditLogger $audit, private SecurityAlertService $alerts) {}

    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'login',
            Failed::class => 'failed',
            Logout::class => 'logout',
            Registered::class => 'registered',
            Verified::class => 'verified',
            PasswordReset::class => 'passwordReset',
            TwoFactorAuthenticationConfirmed::class => 'twoFactorOn',
            TwoFactorAuthenticationDisabled::class => 'twoFactorOff',
            RecoveryCodeReplaced::class => 'recoveryCode',
        ];
    }

    public function login(Login $event): void
    {
        $device = AuditLogger::device(request()->userAgent());

        if ($event->user instanceof User && $event->user->worksInOffice()) {
            rescue(function () use ($event, $device) {
                $before = AuditLog::where('user_id', $event->user->id)->where('action', 'login')->where('created_at', '>', now()->subDays(90))->pluck('details');

                if ($before->isNotEmpty() && !$before->contains(fn($details) => ($details['device'] ?? null) === $device)) {
                    $this->alerts->newDevice($event->user, $device);
                }
            });
        }

        $this->audit->log('login', $event->user, ['device' => $device], $event->user);
    }

    public function failed(Failed $event): void
    {
        $email = (string) ($event->credentials['email'] ?? '');
        $this->audit->log('login.failed', $event->user, ['email' => AuditLogger::maskEmail($email), 'device' => AuditLogger::device(request()->userAgent())]);

        $limit = config('security.alerts.failed_logins');
        $this->alerts->count('failed-account|' . mb_strtolower($email), $limit, 'Many wrong passwords were tried for one account.');
        $this->alerts->count('failed-ip|' . request()->ip(), $limit * 2, 'Many wrong passwords were tried from one place.');
    }

    public function logout(Logout $event): void
    {
        if ($event->user) {
            $this->audit->log('logout', $event->user, ['device' => AuditLogger::device(request()->userAgent())], $event->user);
        }
    }

    public function registered(Registered $event): void
    {
        $this->audit->log('account.registered', $event->user, [], $event->user);
    }

    public function verified(Verified $event): void
    {
        $this->audit->log('email.verified', $event->user, [], $event->user);
    }

    public function passwordReset(PasswordReset $event): void
    {
        $this->audit->log('password.reset', $event->user, ['device' => AuditLogger::device(request()->userAgent())], $event->user);
    }

    public function twoFactorOn(TwoFactorAuthenticationConfirmed $event): void
    {
        $this->audit->log('two_factor.enabled', $event->user, [], $event->user);
    }

    public function twoFactorOff(TwoFactorAuthenticationDisabled $event): void
    {
        $this->audit->log('two_factor.disabled', $event->user);
    }

    public function recoveryCode(RecoveryCodeReplaced $event): void
    {
        $this->audit->log('two_factor.recovery_used', $event->user, [], $event->user);
    }
}
