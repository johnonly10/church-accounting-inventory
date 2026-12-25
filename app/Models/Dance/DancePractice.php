<?php

namespace App\Models\Dance;

use App\Models\Shared\Practice;

class DancePractice extends Practice
{
    public function attendances()
    {
        return $this->hasMany(DancePracticeAttendance::class);
    }
}
