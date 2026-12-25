<?php

namespace Database\Seeders;

use App\Models\Maintenance\MaintenanceTask;
use Database\Seeders\Concerns\SeedsMinistry;
use Illuminate\Database\Seeder;

/**
 * Sample data for the maintenance ministry: the admin, five members, and tasks with the people who do them.
 */
class MaintenanceSeeder extends Seeder
{
    use SeedsMinistry;

    public function run(): void
    {
        $team = $this->applicants('MAINTENANCE', $this->admin('MAINTENANCE'), 'Help us take care of the building.');

        foreach ([
            ['title' => 'Fix the light in the hall', 'location' => 'Main Hall', 'priority' => 'urgent', 'due_at' => now()->addDays(2)->setTime(17, 0)],
            ['title' => 'Clean the air conditioners', 'location' => 'Main Hall', 'status' => 'in_progress', 'due_at' => now()->addWeek()->setTime(17, 0)],
            ['title' => 'Paint the gate', 'location' => 'Entrance', 'priority' => 'low', 'status' => 'done'],
        ] as $i => $data) {
            $task = MaintenanceTask::firstOrCreate(['title' => $data['title']], $data);

            if ($task->wasRecentlyCreated) {
                $task->assignments()->create(['user_id' => $team[$i]->id]);
            }
        }
    }
}
