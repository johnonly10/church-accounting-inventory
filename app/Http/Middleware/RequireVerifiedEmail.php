<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

// Members confirm their email before using these forms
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
