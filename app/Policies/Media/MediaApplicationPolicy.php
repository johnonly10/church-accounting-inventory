<?php

namespace App\Policies\Media;

use App\Policies\Shared\BaseApplicationPolicy;

class MediaApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'MEDIA';
    }
}
