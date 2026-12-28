<?php

namespace App\Policies\Media;

use App\Models\Media\MediaTask;
use App\Models\User;
use App\Policies\Shared\MinistryPolicy;

class MediaTaskPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'MEDIA';
    }

    /**
     * The person who has the task can say how far it is.
     */
    public function respond(User $user, MediaTask $task): bool
    {
        return $task->user_id === $user->id;
    }
}
