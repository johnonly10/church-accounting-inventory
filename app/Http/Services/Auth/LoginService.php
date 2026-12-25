<?php

namespace App\Http\Services\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginService
{
    private const MAX_ATTEMPTS = 5;

    /**
     * Sign in. Returns the message to show when it fails, or null when it worked.
     */
    public function attempt(array $credentials, bool $remember, ?string $ip): ?string
    {
        $key = Str::transliterate(Str::lower($credentials['email']) . '|' . $ip);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return 'Too many login attempts. Please try again in ' . RateLimiter::availableIn($key) . ' seconds.';
        }

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($key);

            return 'Invalid credentials provided.';
        }

        RateLimiter::clear($key);

        return null;
    }
}
