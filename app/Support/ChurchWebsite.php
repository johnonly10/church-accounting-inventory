<?php

namespace App\Support;

// Always links to the live site. For a single record, use the site that has it
class ChurchWebsite
{
    public static function route(string $name, array $parameters = []): string
    {
        return rtrim(config('church.website'), '/') . route($name, $parameters, false);
    }
}
