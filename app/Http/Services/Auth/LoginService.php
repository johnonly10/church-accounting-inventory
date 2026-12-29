<?php

namespace App\Http\Services\Auth;

use App\Http\Services\Security\AuditLogger;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginService
{
    private const MAX_ATTEMPTS = 5;

    public function __construct(private TwoFactorService $twoFactor, private AuditLogger $audit) {}

    // Check an email and password. Returns the person, or the message to show when it fails
    public function check(array $credentials, ?string $ip): User|string
    {
        $key = Str::transliterate(Str::lower($credentials['email']) . '|' . $ip);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $this->audit->logOnce($key, 'login.locked', User::firstWhere('email', $credentials['email']), ['email' => AuditLogger::maskEmail($credentials['email']), 'device' => AuditLogger::device(request()->userAgent())]);

            return 'Too many login attempts. Please try again in ' . RateLimiter::availableIn($key) . ' seconds.';
        }

        if (!Auth::validate($credentials)) {
            RateLimiter::hit($key);
            event(new Failed('web', Auth::getLastAttempted(), $credentials));

            return 'Invalid credentials provided.';
        }

        RateLimiter::clear($key);

        return Auth::getLastAttempted();
    }

    // Sign someone in who proved who they are. Returns the page to open
    public function signIn(User $user, bool $remember): string
    {
        $remember = $remember && (!$user->worksInOffice() || config('security.remember_office_accounts'));

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $this->twoFactor->begin($user, $remember);

            return route('two-factor.challenge');
        }

        Auth::login($user, $remember);

        return $this->start($user);
    }

    // After the right two-step code
    public function finish(User $user): string
    {
        Auth::login($user, $this->twoFactor->finish());

        return $this->start($user);
    }

    private function start(User $user): string
    {
        session()->regenerate();
        session()->flash('toast', "Welcome, {$user->name}!");

        return session()->pull('url.intended', route('home'));
    }
}
