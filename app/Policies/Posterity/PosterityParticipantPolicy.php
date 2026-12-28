<?php

namespace App\Policies\Posterity;

use App\Models\Posterity\PosterityParticipant;
use App\Models\User;
use App\Policies\Shared\MinistryPolicy;

class PosterityParticipantPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'POSTERITY';
    }

    /**
     * Guardians change the details of their own children only.
     */
    public function update(User $user, PosterityParticipant $participant): bool
    {
        return $participant->guardian_id === $user->id;
    }
}
