<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Before a member writes to the church or shares details of a child, the email address has to be theirs.
 * The link is sent right here, and what they typed stays in the form.
 */
class RequireVerifiedEmail
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!config('security.require_verified_email') || !$user || $user->worksInOffice() || $user->hasVerifiedEmail()) {
            return $next($request);
        }

        if (Cache::add("verify-email:{$user->id}", true, now()->addMinutes(5))) {
            $user->sendEmailVerificationNotification();
        }

        $message = "One small step first: we sent a link to {$user->email}. Please open it to confirm your email address, then send this again. Nothing arrived? Look in your spam folder, or try again in five minutes.";

        return $request->expectsJson()
            ? response()->json(['message' => $message], 403)
            : back()->withInput()->with('notice', $message);
    }
}
