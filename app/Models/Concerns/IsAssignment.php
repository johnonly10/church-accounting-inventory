<?php

namespace App\Models\Concerns;

use App\Models\User;

trait IsAssignment
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
