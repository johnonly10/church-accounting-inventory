<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tells browsers what the pages of this site may do.
 */
class SecurityHeaders
{
    /**
     * The pages have scripts and styles inside them, so 'unsafe-inline' is needed for now.
     * Everything from other addresses is refused, except pictures and videos in lessons.
     */
    private const CSP = [
        "default-src 'self'",
        "script-src 'self' 'unsafe-inline'",
        "style-src 'self' 'unsafe-inline'",
        "img-src 'self' data: blob: https:",
        "font-src 'self' data:",
        "connect-src 'self'",
        "media-src 'self'",
        "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://youtu.be https://player.vimeo.com",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $headers->remove('X-Powered-By');

        if (!headers_sent()) {
            header_remove('X-Powered-By');
        }

        if ($request->isSecure() && $seconds = config('security.headers.hsts')) {
            $headers->set('Strict-Transport-Security', "max-age={$seconds}");
        }

        $mode = config('security.headers.csp');

        // While "npm run dev" runs, scripts come from its own address.
        if ($mode !== 'off' && !Vite::isRunningHot()) {
            $headers->set($mode === 'report' ? 'Content-Security-Policy-Report-Only' : 'Content-Security-Policy', implode('; ', self::CSP));
        }

        // On a shared computer, the Back button must not show the pages of someone who signed out.
        if ($request->hasSession() && $request->user() && !in_array(AgentFriendly::class, $request->route()?->gatherMiddleware() ?? [], true)) {
            $headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
