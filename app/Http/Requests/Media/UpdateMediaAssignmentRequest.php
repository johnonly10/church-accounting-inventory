<?php

namespace App\Http\Requests\Media;

class UpdateMediaAssignmentRequest extends StoreMediaAssignmentRequest
{
    /**
     * The person who already has the assignment can stay, also after leaving the ministry.
     */
    protected function people(): array
    {
        return [...parent::people(), $this->route('assignment')->user_id];
    }
}
