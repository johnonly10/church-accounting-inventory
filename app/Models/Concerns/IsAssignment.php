<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Someone the admin put on an event of a ministry.
 */
trait IsAssignment
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
