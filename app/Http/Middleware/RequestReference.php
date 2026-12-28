<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;

// Adds a reference to the log and the error page, so a report can be traced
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
