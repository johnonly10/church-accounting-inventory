<?php

namespace Database\Seeders;

use App\Models\Leader\Event;
use App\Models\Media\MediaAssignment;
use App\Models\Media\MediaTask;
use Database\Seeders\Concerns\SeedsMinistry;
use Illuminate\Database\Seeder;

/**
 * Sample data for the media ministry: the admin, five members, assignments and tasks.
 */
class MediaSeeder extends Seeder
{
    use SeedsMinistry;

    public function run(): void
    {
        $team = $this->applicants('MEDIA', $this->admin('MEDIA'), 'We need help with the camera and the livestream.');

        // Assignments belong to an event of the church (EventSeeder). Without a coming event there are only tasks.
        $event = Event::where('start_at', '>', now())->orderBy('start_at')->first();

        if ($event && MediaAssignment::doesntExist()) {
            foreach (['Camera', 'Sound', 'Slides'] as $i => $duty) {
                MediaAssignment::create([
                    'event_id' => $event->id,
                    'user_id' => $team[$i]->id,
                    'duty' => $duty,
                ]);
            }
        }

        MediaTask::firstOrCreate(['title' => 'Make the poster'], [
            'event_id' => $event?->id,
            'user_id' => $team[0]->id,
            'due_at' => now()->addDays(3)->setTime(17, 0),
        ]);
        MediaTask::firstOrCreate(['title' => 'Edit the Sunday video'], ['user_id' => $team[1]->id, 'status' => 'in_progress']);
    }
}
