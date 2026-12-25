<?php

namespace App\Http\Services\Maintenance;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Maintenance\MaintenanceTask;
use App\Models\User;
use App\Notifications\Maintenance\MaintenanceTaskNotification;
use Illuminate\Support\Facades\DB;

class MaintenanceAssignmentService
{
    public function __construct(private NotificationSender $sender) {}

    /**
     * Only people who are new on the task get an email.
     *
     * @param  array<int>  $people
     */
    public function assign(MaintenanceTask $task, array $people): void
    {
        $new = DB::transaction(function () use ($task, $people) {
            $task->assignments()->whereNotIn('user_id', $people)->delete();
            $new = array_diff($people, $task->assignments()->pluck('user_id')->all());

            foreach ($new as $id) {
                $task->assignments()->create(['user_id' => $id]);
            }

            return $new;
        });

        if ($task->status !== 'done') {
            $this->sender->send(User::findMany($new), new MaintenanceTaskNotification($task));
        }
    }
}
