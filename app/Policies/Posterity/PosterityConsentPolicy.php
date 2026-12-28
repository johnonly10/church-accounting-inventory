<?php

namespace App\Policies\Posterity;

use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use App\Policies\Shared\MinistryPolicy;

class PosterityConsentPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'POSTERITY';
    }

    /**
     * Only the guardian of the child gives consent. An admin can read it, never sign it.
     */
    public function create(User $user, PosterityRegistration $registration): bool
    {
        return $registration->participant->guardian_id === $user->id;
    }
}
