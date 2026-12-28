<?php

namespace App\Policies\Shared;

use App\Models\Shared\MinistryApplication;
use App\Models\User;

// Admins only manage their own ministry. Do not name this after the model, or Laravel picks it as the policy
abstract class BaseApplicationPolicy
{
    abstract protected function role(): string;

    public function manage(User $user, MinistryApplication $application): bool
    {
        return $user->roletype === $this->role() && $application->ministry->roletype === $this->role();
    }
}
