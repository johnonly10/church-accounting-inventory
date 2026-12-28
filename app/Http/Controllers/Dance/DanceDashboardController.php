<?php

namespace App\Http\Controllers\Dance;

use App\Http\Controllers\Controller;
use App\Http\Services\Dance\DanceApplicationService;
use App\Http\Services\Dance\DanceMemberService;
use App\Http\Services\Dance\DancePracticeService;
use App\Http\Services\Music\MusicEventService;

class DanceDashboardController extends Controller
{
    public function __invoke(
        DanceMemberService $members,
        MusicEventService $events,
        DancePracticeService $practices,
        DanceApplicationService $applications,
    ) {
        return view('ministry.dashboard', [
            'area' => 'dance',
            'actions' => ['Add Practice' => route('dance.practices.create')],
            'stats' => [
                'Members' => $members->count(),
                'Upcoming events' => $events->countUpcoming(),
                'Events without dancers' => $events->countWithout('danceAssignments'),
                'New applications' => $applications->countActive(),
            ],
            'bars' => [
                'title' => 'Members who serve',
                'subTitle' => 'At the next events',
                'rows' => $events->servingBars($members->count(), fn($event) => $event->danceAssignments()->distinct()->count('user_id')),
            ],
            'todo' => [
                [$events->countWithout('danceAssignments'), 'event has no dancers', 'events have no dancers', route('dance.assignments.index')],
                $applications->todo(),
            ],
            'events' => $events->upcoming(),
            'eventUrl' => fn($event) => route('dance.assignments.show', $event),
            'eventTag' => fn($event) => $event->dance_assignments_count . ' ' . str('dancer')->plural($event->dance_assignments_count),
            'practices' => $practices->upcoming(),
        ]);
    }
}
