<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\Revenue;
use App\Models\Staff\RevenueCashCount;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RevenueCashCountCollectionService
{
    use ManagesRecords;

    protected function model(): string
    {
        return RevenueCashCount::class;
    }

    public function getPaginateRevenueCashCount(Request $request)
    {
        $query = RevenueCashCount::query()->with('revenueType');
        $query = $this->applyFilter($query, $request);

        $counts = $query->orderByDesc('date')->orderByDesc('id')->paginate(10)->withQueryString();

        $comparison = $this->compareWithRevenue($counts->items());

        foreach ($counts as $count) {
            $count->cashCheck = $comparison[$this->comparisonKey($count)] ?? null;
        }

        return $counts;
    }

    public function getArchiveRevenueCashCount(Request $request)
    {
        $query = RevenueCashCount::onlyTrashed()->with(['revenueType', 'archiver']);
        $query = $this->applyFilter($query, $request);

        return $query->orderByDesc('deleted_at')->paginate(10)->withQueryString();
    }

    protected function applyFilter($query, Request $request)
    {
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('revenue_type')) {
            $query->where('revenue_type_id', $request->revenue_type);
        }

        return $query;
    }

    /**
     * Counted cash beside the cash revenue recorded for the same date and revenue type.
     * Keys look like "2026-01-04|3". Several counts for one date and type are added together.
     */
    public function compareWithRevenue(iterable $counts): Collection
    {
        $counts = collect($counts)->filter(fn($count) => $count->revenue_type_id && $count->date);

        if ($counts->isEmpty()) {
            return collect();
        }

        $dates = $counts->map(fn($count) => $count->date->toDateString())->unique()->values();
        $types = $counts->pluck('revenue_type_id')->unique()->values();

        $recorded = Revenue::join('revenue_collections', 'revenues.revenue_collection_id', '=', 'revenue_collections.id')
            ->where('revenues.payment_method', 'cash')
            ->whereIn('revenues.revenue_type_id', $types)
            ->whereIn(DB::raw('DATE(revenue_collections.collection_date)'), $dates)
            ->groupBy('day', 'revenues.revenue_type_id')
            ->toBase()
            ->get([
                DB::raw('DATE(revenue_collections.collection_date) as day'),
                'revenues.revenue_type_id',
                DB::raw('SUM(revenues.amount) as amount'),
            ])
            ->keyBy(fn($row) => $row->day . '|' . $row->revenue_type_id);

        return RevenueCashCount::whereIn('revenue_type_id', $types)
            ->whereIn(DB::raw('DATE(date)'), $dates)
            ->get()
            ->groupBy(fn($count) => $this->comparisonKey($count))
            ->map(function ($group, $key) use ($recorded) {
                $counted = round($group->sum('total'), 2);
                $expected = round((float) ($recorded[$key]->amount ?? 0), 2);

                return ['recorded' => $expected, 'difference' => round($counted - $expected, 2)];
            });
    }

    public function comparisonKey(RevenueCashCount $count): string
    {
        return $count->date?->toDateString() . '|' . $count->revenue_type_id;
    }
}
