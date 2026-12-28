<?php

namespace App\Support;

/**
 * Links in emails. They open the real website, also when the email was sent from another computer.
 * Use it for pages everyone has. A link to one record must stay on the site that has the record.
 */
class ChurchWebsite
{
    public static function route(string $name, array $parameters = []): string
    {
        return rtrim(config('church.website'), '/') . route($name, $parameters, false);
    }
}
