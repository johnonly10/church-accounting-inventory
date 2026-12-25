<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Revenue\RevenueCashCount\StoreRevenueCashCountRequest;
use App\Http\Services\Staff\RevenueCashCountCollectionService;
use App\Http\Services\Staff\RevenueTypeService;
use App\Models\Staff\RevenueCashCount;
use Illuminate\Http\Request;

class RevenueCashCountController extends Controller
{
    public function __construct(private RevenueCashCountCollectionService $revenueCashCountCollectionService, private RevenueTypeService $revenueTypeService) {}

    public function index(Request $request)
    {
        $revenueCashCounts = $this->revenueCashCountCollectionService->getPaginateRevenueCashCount($request);
        $revenueTypes = $this->revenueTypeService->options();

        return view('staff.revenue-denomination.index', compact('revenueCashCounts', 'revenueTypes'));
    }

    public function create()
    {
        $revenueTypes = $this->revenueTypeService->selectable();

        return view('staff.revenue-denomination.create', compact('revenueTypes'));
    }

    public function store(StoreRevenueCashCountRequest $request)
    {
        $this->revenueCashCountCollectionService->create($request->validated());

        return redirect()->route('staff.revenue-cash-counts.index')->with('success', 'Denomination saved');
    }

    public function edit(RevenueCashCount $revenueCashCount)
    {
        $revenueCashCount->load(['creator', 'updater']);
        $revenueTypes = $this->revenueTypeService->selectable($revenueCashCount->revenue_type_id);

        return view('staff.revenue-denomination.edit', compact('revenueCashCount', 'revenueTypes'));
    }

    public function update(StoreRevenueCashCountRequest $request, RevenueCashCount $revenueCashCount)
    {
        $this->revenueCashCountCollectionService->update($revenueCashCount, $request->validated());

        return redirect()->route('staff.revenue-cash-counts.index')->with('success', 'Denomination updated');
    }

    public function archived(Request $request)
    {
        $revenueCashCounts = $this->revenueCashCountCollectionService->getArchiveRevenueCashCount($request);
        $revenueTypes = $this->revenueTypeService->options();

        return view('staff.revenue-denomination.archive', compact('revenueCashCounts', 'revenueTypes'));
    }

    public function archive(RevenueCashCount $revenueCashCounts)
    {
        $this->revenueCashCountCollectionService->archive($revenueCashCounts);

        return redirect()->route('staff.revenue-cash-counts.index')->with('success', 'Denomination archived');
    }

    public function restore($id)
    {
        $this->revenueCashCountCollectionService->restore($id);

        return redirect()->route('staff.revenue-cash-counts.archived')->with('success', 'Denomination restored');
    }

    public function forceDelete($id)
    {
        $this->revenueCashCountCollectionService->forceDelete($id);

        return redirect()->route('staff.revenue-cash-counts.archived')->with('success', 'Denomination permanently deleted');
    }
}
