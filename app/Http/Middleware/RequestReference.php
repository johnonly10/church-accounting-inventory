<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;

/**
 * Gives every request a short reference. It is in each line of the log and on the error page,
 * so what a member reports can be found in the log.
 */
class RequestReference
{
    public function handle(Request $request, Closure $next)
    {
        Context::add('reference', Str::upper(Str::random(8)));

        return $next($request);
    }

    public static function current(): ?string
    {
        return Context::get('reference');
    }
}
