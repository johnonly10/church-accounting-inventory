<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\Ministry\PracticeService;
use App\Models\Dance\DanceAssignment;
use App\Models\Dance\DancePractice;
use App\Models\Shared\Practice;
use App\Notifications\Dance\DancePracticeNotification;
use Illuminate\Notifications\Notification;

class DancePracticeService extends PracticeService
{
    public function role(): string
    {
        return 'DANCE';
    }

    protected function model(): string
    {
        return DancePractice::class;
    }

    protected function assignment(): string
    {
        return DanceAssignment::class;
    }

    protected function notification(Practice $practice): Notification
    {
        return new DancePracticeNotification($practice);
    }
}
