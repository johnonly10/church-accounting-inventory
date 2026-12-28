<?php

namespace App\Policies\Ushering;

use App\Policies\Shared\BaseApplicationPolicy;

class ApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'USHERING';
    }
}
