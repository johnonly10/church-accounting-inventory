<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\TransformsRequest;

/**
 * Keeps two kinds of input away from the pages, which bots send often and which only gave errors:
 * letters the database cannot save, and lists in the address, like ?search[]=x.
 * No page of this site reads a list from the address. Lists in forms are not touched.
 */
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
