<?php

namespace App\Support;

/**
 * Links in emails. On the live site they always start with the church's own address, never with the
 * address of the request, which a visitor could fake to steal a reset link.
 */
class SiteUrl
{
    public static function to(string $path): string
    {
        return app()->isProduction() ? rtrim(config('church.website'), '/') . '/' . ltrim($path, '/') : url($path);
    }
}
