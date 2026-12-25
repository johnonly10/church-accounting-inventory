<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Music\MusicAssignment;
use App\Models\Music\MusicEvent;
use App\Models\User;
use App\Notifications\Music\MusicAssignmentNotification;

class MusicAssignmentService
{
    public function __construct(
        private MusicAvailabilityService $availability,
        private NotificationSender $sender,
        private MusicPracticeService $practices,
    ) {}

    /**
     * Returns why the person cannot be assigned, or null when it is saved.
     */
    public function assign(MusicEvent $event, array $data): ?string
    {
        $person = User::findOrFail($data['user_id']);

        if ($conflict = $this->availability->conflict($person->id, $event)) {
            return "{$person->name} is already assigned to {$conflict} at this time.";
        }

        $assignment = $event->assignments()->create($data);
        $this->sender->send([$person], new MusicAssignmentNotification($assignment));
        $this->practices->tellTeam($event, [$person]);

        return null;
    }

    public function remove(MusicAssignment $assignment): void
    {
        $assignment->delete();
    }
}
