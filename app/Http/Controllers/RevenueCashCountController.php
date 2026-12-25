<?php

namespace App\Http\Controllers;

use App\Http\Requests\Revenue\RevenueCashCount\StoreRevenueCashCountRequest;
use App\Models\RevenueCashCount;
use App\Models\RevenueType;
use App\Services\RevenueCashCountCollectionService;
use Illuminate\Http\Request;

class RevenueCashCountController extends Controller
{
    protected RevenueCashCountCollectionService $revenueCashCountCollectionService;

    public function __construct(RevenueCashCountCollectionService $revenueCashCountCollectionService)
    {
        $this->revenueCashCountCollectionService = $revenueCashCountCollectionService;
    }

    public function index(Request $request)
    {
        $service = $this->revenueCashCountCollectionService;
        $revenueCashCounts = $service->getPaginateRevenueCashCount($request);
        $comparison = $service->compareWithRevenue($revenueCashCounts->items());

        foreach ($revenueCashCounts as $count) {
            $count->cashCheck = $comparison[$service->comparisonKey($count)] ?? null;
        }

        $revenueTypes = RevenueType::orderBy('name')->pluck('name', 'id');

        return view('staff.revenue-denomination.index', compact('revenueCashCounts', 'revenueTypes'));
    }

    public function create()
    {
        $revenueTypes = RevenueType::orderBy('name')->get();

        return view('staff.revenue-denomination.create', compact('revenueTypes'));
    }

    public function store(StoreRevenueCashCountRequest $request)
    {
        RevenueCashCount::create($request->validated());

        return redirect()->route('staff.revenue-cash-counts.index')->with('success', 'Denomination saved');
    }

    public function edit(RevenueCashCount $revenueCashCount)
    {
        $revenueCashCount->load(['creator', 'updater']);
        $revenueTypes = RevenueType::withTrashed()
            ->where(fn($q) => $q->whereNull('deleted_at')->orWhere('id', $revenueCashCount->revenue_type_id))
            ->orderBy('name')
            ->get();

        return view('staff.revenue-denomination.edit', compact('revenueCashCount', 'revenueTypes'));
    }

    public function update(StoreRevenueCashCountRequest $request, RevenueCashCount $revenueCashCount)
    {
        $revenueCashCount->update($request->validated());

        return redirect()->route('staff.revenue-cash-counts.index')->with('success', 'Denomination updated');
    }

    public function archived(Request $request)
    {
        $revenueCashCounts = $this->revenueCashCountCollectionService->getArchiveRevenueCashCount($request);
        $revenueTypes = RevenueType::orderBy('name')->pluck('name', 'id');

        return view('staff.revenue-denomination.archive', compact('revenueCashCounts', 'revenueTypes'));
    }

    public function archive(RevenueCashCount $revenueCashCounts)
    {
        $revenueCashCounts->delete();

        return redirect()->route('staff.revenue-cash-counts.index')->with('success', 'Denomination archived');
    }

    public function restore($id)
    {
        RevenueCashCount::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('staff.revenue-cash-counts.archived')->with('success', 'Denomination restored');
    }

    public function forceDelete($id)
    {
        RevenueCashCount::onlyTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('staff.revenue-cash-counts.archived')->with('success', 'Denomination permanently deleted');
    }
}
