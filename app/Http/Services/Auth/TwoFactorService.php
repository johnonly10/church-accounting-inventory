<?php

namespace App\Http\Services\Auth;

use App\Http\Services\Security\AuditLogger;
use App\Http\Services\Security\SecurityAlertService;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Laravel\Fortify\Actions;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;

/**
 * Two-step sign-in with an app such as Google Authenticator. The codes and secrets are Fortify's.
 */
class TwoFactorService
{
    private const PENDING = 'two_factor_login';

    private const MINUTES = 10;

    public function __construct(
        private TwoFactorAuthenticationProvider $provider,
        private AuditLogger $audit,
        private SecurityAlertService $alerts,
    ) {}

    /** The password was right; now wait for the code. Nobody is signed in yet. */
    public function begin(User $user, bool $remember): void
    {
        Session::regenerate();
        // The end of the password hash stops this sign-in when the password changes in between.
        Session::put(self::PENDING, ['id' => $user->id, 'remember' => $remember, 'until' => now()->addMinutes(self::MINUTES)->timestamp, 'password' => sha1($user->password)]);
    }

    public function pendingUser(): ?User
    {
        $pending = Session::get(self::PENDING);
        $user = $pending && $pending['until'] > now()->timestamp ? User::find($pending['id']) : null;

        return $user && $user->hasEnabledTwoFactorAuthentication() && hash_equals($pending['password'], sha1($user->password)) ? $user : null;
    }

    /** @return bool whether to remember this device */
    public function finish(): bool
    {
        return (bool) (Session::pull(self::PENDING)['remember'] ?? false);
    }

    /**
     * Check a code of the app or a recovery code. Returns the message to show, or null when it is right.
     */
    public function check(User $user, string $code): ?string
    {
        $key = "two-factor|{$user->id}";

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return 'Too many tries. Please wait ' . RateLimiter::availableIn($key) . ' seconds and try again.';
        }

        $code = str_replace(' ', '', $code);

        if (preg_match('/^\d{6}$/', $code) && $this->provider->verify(Fortify::currentEncrypter()->decrypt($user->two_factor_secret), $code)) {
            RateLimiter::clear($key);

            return null;
        }

        $recovery = collect($user->recoveryCodes())->first(fn($saved) => hash_equals($saved, $code));

        if ($recovery) {
            // Each recovery code works once.
            $user->replaceRecoveryCode($recovery);
            RateLimiter::clear($key);

            return null;
        }

        RateLimiter::hit($key, 300);
        $this->audit->log('two_factor.failed', $user, [], $user);
        $this->alerts->count($key, 5, 'Someone knew the password of an office account, but typed wrong sign-in codes several times.');

        return 'This code is not right. Use the newest code in your app, or one of your recovery codes.';
    }

    public function start(User $user): void
    {
        app(Actions\DisableTwoFactorAuthentication::class)($user);
        app(Actions\EnableTwoFactorAuthentication::class)($user);
    }

    public function confirm(User $user, string $code): void
    {
        app(Actions\ConfirmTwoFactorAuthentication::class)($user, str_replace(' ', '', $code));
    }

    public function newRecoveryCodes(User $user): void
    {
        app(Actions\GenerateNewRecoveryCodes::class)($user);
    }

    public function stop(User $user): void
    {
        app(Actions\DisableTwoFactorAuthentication::class)($user);
    }
}
