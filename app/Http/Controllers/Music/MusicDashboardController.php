<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Controller;
use App\Http\Services\Music\MusicApplicationService;
use App\Http\Services\Music\MusicEventService;
use App\Http\Services\Music\MusicMemberService;
use App\Http\Services\Music\MusicPracticeService;

class MusicDashboardController extends Controller
{
    public function __invoke(
        MusicMemberService $members,
        MusicEventService $events,
        MusicPracticeService $practices,
        MusicApplicationService $applications,
    ) {
        return view('ministry.dashboard', [
            'area' => 'music',
            'actions' => ['Post Event' => route('music.events.create'), 'Add Practice' => route('music.practices.create')],
            'stats' => [
                'Members' => $members->count(),
                'Upcoming events' => $events->countUpcoming(),
                'Events without a team' => $events->countWithout('assignments'),
                'New applications' => $applications->countActive(),
            ],
            'bars' => [
                'title' => 'Members who serve',
                'subTitle' => 'At the next events',
                'rows' => $events->servingBars($members->count(), fn($event) => $event->assignments()->distinct()->count('user_id')),
            ],
            'todo' => [
                [$events->countWithout('assignments'), 'event has no team', 'events have no team', route('music.events.index')],
                [$events->countWithout('lineup'), 'event has no songs', 'events have no songs', route('music.events.index')],
                $applications->todo(),
            ],
            'events' => $events->upcoming(),
            'eventUrl' => fn($event) => route('music.events.edit', $event),
            'eventTag' => fn($event) => $event->assignments_count . ' in the team, ' . $event->lineup_count . ' ' . str('song')->plural($event->lineup_count),
            'practices' => $practices->upcoming(),
        ]);
    }
}
