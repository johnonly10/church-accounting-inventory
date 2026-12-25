<?php

namespace App\Policies\Shared;

use App\Models\User;

/**
 * Only the admins of a ministry manage its records.
 */
abstract class MinistryPolicy
{
    abstract protected function role(): string;

    public function manage(User $user): bool
    {
        return $user->roletype === $this->role();
    }
}
