<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Revenue\StoreRevenueRequest;
use App\Http\Requests\Staff\Revenue\UpdateRevenueRequest;
use App\Http\Services\Staff\RevenueService;
use App\Http\Services\Staff\RevenueTypeService;
use App\Models\Staff\Revenue;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function __construct(private RevenueService $revenueService, private RevenueTypeService $revenueTypeService) {}

    public function index(Request $request)
    {
        $data = $this->revenueService->getPaginatedRevenues($request);
        $data['revenueTypes'] = $this->revenueTypeService->options();

        return view('staff.revenue.index', $data);
    }

    public function create()
    {
        $revenueTypes = $this->revenueTypeService->selectable();

        return view('staff.revenue.create', compact('revenueTypes'));
    }

    public function store(StoreRevenueRequest $request)
    {
        $count = $this->revenueService->createCollection($request->validated());

        return redirect()->route('staff.revenues.index')
            ->with('success', $count === 1 ? 'Revenue saved' : "{$count} revenues saved");
    }

    public function edit(Revenue $revenue)
    {
        $revenue->load(['revenueCollection', 'creator', 'updater']);
        $revenueTypes = $this->revenueTypeService->selectable($revenue->revenue_type_id);

        return view('staff.revenue.edit', compact('revenue', 'revenueTypes'));
    }

    public function update(UpdateRevenueRequest $request, Revenue $revenue)
    {
        $this->revenueService->update($revenue, $request->validated());

        return redirect()->route('staff.revenues.index')->with('success', 'Revenue updated');
    }

    public function archived(Request $request)
    {
        $revenues = $this->revenueService->getArchivedRevenues($request);
        $revenueTypes = $this->revenueTypeService->options();

        return view('staff.revenue.archive', compact('revenues', 'revenueTypes'));
    }

    public function archive(Revenue $revenue)
    {
        $this->revenueService->archive($revenue);

        return redirect()->route('staff.revenues.index')->with('success', 'Revenue archived');
    }

    public function restore($id)
    {
        $this->revenueService->restore($id);

        return redirect()->route('staff.revenues.archived')->with('success', 'Revenue restored');
    }

    public function forceDelete($id)
    {
        $this->revenueService->forceDelete($id);

        return redirect()->route('staff.revenues.archived')->with('success', 'Revenue permanently deleted');
    }
}
