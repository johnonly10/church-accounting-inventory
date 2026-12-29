<?php

namespace App\Policies\Staff;

use App\Policies\Shared\BaseApplicationPolicy;

class StaffApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'STAFF';
    }
}
