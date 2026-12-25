<?php

namespace App\Policies\Shared;

use App\Models\Shared\MinistryApplication;
use App\Models\User;

/**
 * An admin manages the applications to their own ministry, and no others.
 * Not named after the model, because Laravel would then use this class itself as its policy.
 */
abstract class BaseApplicationPolicy
{
    abstract protected function role(): string;

    public function manage(User $user, MinistryApplication $application): bool
    {
        return $user->roletype === $this->role() && $application->ministry->roletype === $this->role();
    }
}
