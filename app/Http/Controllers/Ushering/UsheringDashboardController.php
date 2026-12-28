<?php

namespace App\Http\Controllers\Ushering;

use App\Http\Controllers\Controller;
use App\Http\Services\Ushering\ApplicationService;
use App\Http\Services\Ushering\SeatingPlanService;

class UsheringDashboardController extends Controller
{
    public function __invoke(SeatingPlanService $plans, ApplicationService $applications)
    {
        $withoutFacilitators = $plans->countWithoutFacilitators();
        $upcoming = $plans->upcoming();

        return view('ministry.dashboard', [
            'area' => 'ushering',
            'actions' => ['Add Seating Plan' => route('ushering.seating-plans.create')],
            'stats' => [
                'Ushers' => $plans->people()->count(),
                'Upcoming services' => $plans->countUpcoming(),
                'Without facilitators' => $withoutFacilitators,
                'New applications' => $applications->countActive(),
            ],
            'bars' => [
                'title' => 'Occupied chairs',
                'subTitle' => 'Marked on the seating plans of the next services',
                'rows' => $upcoming->map(fn($plan) => [
                    'label' => "{$plan->name}, {$plan->starts_at->format('M j')}",
                    'total' => $plan->seats_count,
                    'of' => $plan->seatCount(),
                ]),
            ],
            'todo' => [
                [$withoutFacilitators, 'service has no facilitators', 'services have no facilitators', route('ushering.seating-plans.index')],
                $applications->todo(),
            ],
            'events' => $upcoming,
            'eventUrl' => fn($plan) => route('ushering.seating-plans.show', $plan),
            'eventTag' => fn($plan) => $plan->facilitators_count . ' ' . str('facilitator')->plural($plan->facilitators_count),
        ]);
    }
}
