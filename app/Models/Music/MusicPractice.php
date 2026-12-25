<?php

namespace App\Models\Music;

use App\Models\Shared\Practice;

class MusicPractice extends Practice
{
    public function attendances()
    {
        return $this->hasMany(MusicPracticeAttendance::class);
    }
}
