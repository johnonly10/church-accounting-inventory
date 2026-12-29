<?php

namespace App\Http\Services\IT;

class ITDashboardService
{
    public function __construct(
        private UserMonitoringService $users,
        private LoginActivityService $logins,
        private TicketService $tickets,
        private SystemMonitoringService $system,
    ) {}

    public function summary(): array
    {
        $users = $this->users->counts();
        $tickets = $this->tickets->countByStatus();

        return [
            'health' => $this->system->health(),
            'errorLog' => $this->system->recentErrors(5),
            'stats' => [
                ['Registered users', $users['total'], route('it.users.index')],
                ['New in 30 days', $users['new'], route('it.users.index', ['date_from' => now()->subDays(29)->toDateString(), 'date_to' => now()->toDateString()])],
                ['Active in 30 days', $users['active'], route('it.logins.index', ['action' => 'login'])],
                ['Sign-ins today', $this->logins->countToday('login'), route('it.logins.index', ['action' => 'login', 'date_from' => now()->toDateString(), 'date_to' => now()->toDateString()])],
                ['Open tickets', $tickets['open'], route('it.tickets.index', ['status' => 'open'])],
                ['In progress', $tickets['in_progress'], route('it.tickets.index', ['status' => 'in_progress'])],
                ['Resolved', $tickets['resolved'], route('it.tickets.index', ['status' => 'resolved'])],
                ['Critical, not fixed', $this->tickets->countCritical(), route('it.tickets.index', ['priority' => 'critical', 'order' => 'priority'])],
            ],
        ];
    }
}
