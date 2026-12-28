<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\RevenueType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RevenueTypeService
{
    use ManagesRecords;

    protected function model(): string
    {
        return RevenueType::class;
    }

    public function getPaginateRevenueType(Request $request)
    {
        $query = RevenueType::query();
        $query = $this->applyFilter($query, $request);
        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function getArchiveRevenueType(Request $request)
    {
        $query = RevenueType::query()->onlyTrashed();
        $query = $this->applyFilter($query, $request);
        return $query->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    protected function applyFilter($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    protected function isInUse(Model $record): bool
    {
        return $record->revenues()->withTrashed()->exists()
            || $record->revenueCashCounts()->withTrashed()->exists();
    }

    // Keeps the saved choice in the list, even when it is archived
    public function selectable(?int $current = null)
    {
        return RevenueType::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->orWhere('id', $current))
            ->orderBy('name')
            ->get();
    }

    public function options()
    {
        return RevenueType::orderBy('name')->pluck('name', 'id');
    }
}
