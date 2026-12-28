<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\TransformsRequest;

// Bots send letters the database cannot save and lists in the address. Both only gave errors
class CleanInput extends TransformsRequest
{
    public function handle($request, Closure $next)
    {
        $request->query->replace(array_filter($request->query->all(), fn($value) => !is_array($value)));

        return parent::handle($request, $next);
    }

    protected function transform($key, $value)
    {
        return is_string($value) && !mb_check_encoding($value, 'UTF-8') ? mb_scrub($value, 'UTF-8') : $value;
    }
}
