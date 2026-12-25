<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\Ministry\PracticeService;
use App\Models\Music\MusicAssignment;
use App\Models\Music\MusicEvent;
use App\Models\Music\MusicPractice;
use App\Models\Shared\Practice;
use App\Notifications\Music\MusicPracticeNotification;
use Illuminate\Notifications\Notification;

class MusicPracticeService extends PracticeService
{
    public function role(): string
    {
        return 'MUSIC';
    }

    protected function model(): string
    {
        return MusicPractice::class;
    }

    protected function assignment(): string
    {
        return MusicAssignment::class;
    }

    protected function notification(Practice $practice): Notification
    {
        return new MusicPracticeNotification(collect([$practice]), $practice->musicEvent);
    }

    /**
     * One email with all coming practices of an event and the role of the person.
     *
     * @param  bool  $cancelled  also say so when there are none any more
     */
    public function tellTeam(MusicEvent $event, iterable $people, bool $cancelled = false): void
    {
        $practices = $event->practices()->where('ends_at', '>', now())->orderBy('starts_at')->get();

        if ($practices->isNotEmpty() || $cancelled) {
            $this->sender->send($people, new MusicPracticeNotification($practices, $event));
        }
    }
}
