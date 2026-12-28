<?php

namespace App\Http\Controllers\Ushering;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ushering\SeatingPlan\SaveSeatingPlanRequest;
use App\Http\Services\Ushering\SeatingPlanService;
use App\Models\Ushering\SeatingPlan;
use Illuminate\Http\Request;

class SeatingPlanController extends Controller
{
    public function __construct(private SeatingPlanService $seatingPlanService) {}

    public function index(Request $request)
    {
        return view('ushering.seating-plans.index', ['plans' => $this->seatingPlanService->getPaginatedPlans($request)]);
    }

    public function create()
    {
        return view('ushering.seating-plans.create', [
            'events' => $this->seatingPlanService->events(),
            'people' => $this->seatingPlanService->people(),
            'sections' => $this->seatingPlanService->formSections(),
        ]);
    }

    public function store(SaveSeatingPlanRequest $request)
    {
        $plan = $this->seatingPlanService->create($request->validated());

        return redirect()->route('ushering.seating-plans.show', $plan)->with('success', 'Seating Plan Successfully Created');
    }

    /**
     * The drawing of the room, ready to print.
     */
    public function show(SeatingPlan $seatingPlan)
    {
        return view('ushering.seating-plans.show', ['plan' => $seatingPlan->load(['rows', 'event', 'facilitators.user'])]);
    }

    public function edit(SeatingPlan $seatingPlan)
    {
        return view('ushering.seating-plans.edit', [
            'plan' => $seatingPlan,
            'events' => $this->seatingPlanService->events($seatingPlan),
            'people' => $this->seatingPlanService->people($seatingPlan),
            'sections' => $this->seatingPlanService->formSections($seatingPlan),
        ]);
    }

    public function update(SaveSeatingPlanRequest $request, SeatingPlan $seatingPlan)
    {
        $this->seatingPlanService->update($seatingPlan, $request->validated());

        return redirect()->route('ushering.seating-plans.show', $seatingPlan)->with('success', 'Seating Plan Successfully Updated');
    }

    public function archived(Request $request)
    {
        return view('ushering.seating-plans.archive', ['plans' => $this->seatingPlanService->getArchivedPlans($request)]);
    }

    public function archive(SeatingPlan $seatingPlan)
    {
        $this->seatingPlanService->archive($seatingPlan);

        return redirect()->route('ushering.seating-plans.index')->with('success', 'Seating Plan Successfully Archived');
    }

    public function restore($id)
    {
        $this->seatingPlanService->restore($id);

        return redirect()->route('ushering.seating-plans.archived')->with('success', 'Seating Plan Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->seatingPlanService->forceDelete($id);

        return redirect()->route('ushering.seating-plans.archived')->with('success', 'Seating Plan Successfully Deleted');
    }
}
