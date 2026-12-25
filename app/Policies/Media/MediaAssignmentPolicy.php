<?php

namespace App\Policies\Media;

use App\Policies\Shared\MinistryPolicy;

class MediaAssignmentPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'MEDIA';
    }
}
