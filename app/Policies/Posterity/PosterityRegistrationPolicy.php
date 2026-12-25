<?php

namespace App\Policies\Posterity;

use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use App\Policies\Shared\MinistryPolicy;

class PosterityRegistrationPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'POSTERITY';
    }

    /**
     * Guardians cancel the registrations of their own children only.
     */
    public function cancel(User $user, PosterityRegistration $registration): bool
    {
        return $registration->participant->guardian_id === $user->id;
    }
}
