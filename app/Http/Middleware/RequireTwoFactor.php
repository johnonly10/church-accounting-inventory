<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Roles that must use two-step sign-in set it up before they can open the back office.
 */
class RequireTwoFactor
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user?->mustUseTwoFactor() || $user->hasEnabledTwoFactorAuthentication() || $request->routeIs('security.*')) {
            return $next($request);
        }

        $isOffice = collect($request->route()?->gatherMiddleware())->contains(fn($name) => is_string($name) && str_starts_with($name, 'roletype:'));

        if (!$isOffice) {
            return $next($request);
        }

        abort_if($request->expectsJson(), 403);

        return redirect()->route('security.index')->with('notice', 'To keep our church family safe, please turn on two-step sign-in first. It takes about two minutes.');
    }
}
