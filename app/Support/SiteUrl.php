<?php

namespace App\Support;

// Never uses the request's address, because a visitor could fake it to steal a reset link
class SiteUrl
{
    public static function to(string $path): string
    {
        return app()->isProduction() ? rtrim(config('church.website'), '/') . '/' . ltrim($path, '/') : url($path);
    }
}
