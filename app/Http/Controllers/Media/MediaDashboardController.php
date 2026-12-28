<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Controller;
use App\Http\Services\Media\MediaApplicationService;
use App\Http\Services\Media\MediaAssignmentService;
use App\Http\Services\Media\MediaMemberService;
use App\Http\Services\Media\MediaTaskService;
use App\Http\Services\Music\MusicEventService;

class MediaDashboardController extends Controller
{
    public function __invoke(
        MediaMemberService $members,
        MediaAssignmentService $assignments,
        MediaTaskService $tasks,
        MusicEventService $events,
        MediaApplicationService $applications,
    ) {
        return view('ministry.dashboard', [
            'area' => 'media',
            'actions' => ['Add Assignment' => route('media.assignments.create'), 'Add Task' => route('media.tasks.create')],
            'stats' => [
                'Members' => $members->count(),
                'Unfinished tasks' => $tasks->countUnfinished(),
                'Services without a team' => $assignments->countServicesWithoutTeam(),
                'New applications' => $applications->countActive(),
            ],
            'bars' => [
                'title' => 'Members who serve',
                'subTitle' => 'At the next events',
                'rows' => $events->servingBars($members->count(), fn($event) => $assignments->countFor($event)),
            ],
            'todo' => [
                [$assignments->countServicesWithoutTeam(), 'service has no media team', 'services have no media team', route('media.assignments.create')],
                $applications->todo(),
            ],
            'events' => $events->upcoming(),
            'eventUrl' => fn($event) => route('media.assignments.create', ['event' => $event->event_id ?? "service-{$event->id}"]),
            'eventTag' => fn($event) => $assignments->countFor($event) . ' assigned',
            'tasks' => $tasks->urgent(),
            'taskUrl' => fn($task) => route('media.tasks.edit', $task),
        ]);
    }
}
