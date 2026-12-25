<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Revenue\RevenueType\StoreRevenueTypeRequest;
use App\Http\Requests\Staff\Revenue\RevenueType\UpdateRevenueTypeRequest;
use App\Http\Services\Staff\RevenueTypeService;
use App\Models\Staff\RevenueType;
use Illuminate\Http\Request;

class RevenueTypeController extends Controller
{
    public function __construct(private RevenueTypeService $revenueTypeService) {}

    public function index(Request $request)
    {
        $revenue_types = $this->revenueTypeService->getPaginateRevenueType($request);

        return view('staff.revenue-types.index', compact('revenue_types'));
    }

    public function create()
    {
        return view('staff.revenue-types.create');
    }

    public function store(StoreRevenueTypeRequest $request)
    {
        $this->revenueTypeService->create($request->validated());

        return redirect()->route('staff.revenue-types.index')->with('success', 'Revenue Type Successfully Created');
    }

    public function edit(RevenueType $revenueType)
    {
        return view('staff.revenue-types.edit', compact('revenueType'));
    }

    public function update(UpdateRevenueTypeRequest $request, RevenueType $revenueType)
    {
        $this->revenueTypeService->update($revenueType, $request->validated());

        return redirect()->route('staff.revenue-types.index')->with('success', 'Revenue Type Successfully Updated');
    }

    public function archived(Request $request)
    {
        $revenue_types = $this->revenueTypeService->getArchiveRevenueType($request);

        return view('staff.revenue-types.archive', compact('revenue_types'));
    }

    public function archive(RevenueType $revenueType)
    {
        $this->revenueTypeService->archive($revenueType);

        return redirect()->route('staff.revenue-types.index')->with('success', 'Revenue Type Successfully Archived');
    }

    public function restore($id)
    {
        $this->revenueTypeService->restore($id);

        return redirect()->route('staff.revenue-types.archived')->with('success', 'Revenue Type Successfully Restored');
    }

    public function forceDelete($id)
    {
        if (!$this->revenueTypeService->forceDelete($id)) {
            return redirect()->route('staff.revenue-types.archived')->with('error', 'This revenue type is still used by revenues or denominations, so it can only stay archived.');
        }

        return redirect()->route('staff.revenue-types.archived')->with('success', 'Revenue Type Successfully Deleted');
    }
}
