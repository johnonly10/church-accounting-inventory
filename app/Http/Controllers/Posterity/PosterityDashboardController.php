<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Services\Posterity\PosterityApplicationService;
use App\Http\Services\Posterity\PosterityEventService;
use App\Http\Services\Posterity\PosterityNotificationService;
use App\Http\Services\Posterity\PosterityParticipantService;
use App\Http\Services\Posterity\PosterityRegistrationService;

class PosterityDashboardController extends Controller
{
    public function __invoke(
        PosterityEventService $events,
        PosterityParticipantService $participants,
        PosterityRegistrationService $registrations,
        PosterityNotificationService $notifications,
        PosterityApplicationService $applications,
    ) {
        $withoutConsent = $registrations->countWithoutConsent();
        $failed = $notifications->countFailed();

        return view('ministry.dashboard', [
            'area' => 'posterity',
            'actions' => ['Add Event' => route('posterity.events.create')],
            'stats' => [
                'Children' => $participants->count(),
                'Upcoming events' => $events->countUpcoming(),
                'Waiting for consent' => $withoutConsent,
                'Emails not sent' => $failed,
                'New applications' => $applications->countActive(),
            ],
            'events' => $events->upcoming(),
            'eventUrl' => fn($event) => route('posterity.events.show', $event),
            'eventTag' => fn($event) => $event->registrations_count . ' ' . str('child')->plural($event->registrations_count),
            'bars' => ['title' => 'Attendance', 'subTitle' => 'Children who came to the last events', 'rows' => $events->attendanceBars()],
            'todo' => [
                [$withoutConsent, 'child has no permission yet', 'children have no permission yet', route('posterity.registrations.index')],
                [$failed, 'email to a parent was not sent', 'emails to parents were not sent', route('posterity.notifications.index')],
                $applications->todo(),
            ],
        ]);
    }
}
