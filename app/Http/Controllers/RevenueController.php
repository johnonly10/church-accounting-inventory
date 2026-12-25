<?php

namespace App\Http\Controllers;

use App\Http\Requests\Revenue\StoreRevenueRequest;
use App\Http\Requests\Revenue\UpdateRevenueRequest;
use App\Models\Revenue;
use App\Models\RevenueCollection;
use App\Models\RevenueType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Revenue::with(['revenueCollection', 'revenueType']);
        $this->applyFilters($query, $request);

        $total = (clone $query)->sum('amount');

        $revenues = $query
            ->orderByDesc(
                RevenueCollection::withTrashed()
                    ->select('collection_date')
                    ->whereColumn('revenue_collections.id', 'revenues.revenue_collection_id')
            )
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $revenueTypes = RevenueType::orderBy('name')->pluck('name', 'id');

        return view('staff.revenue.index', compact('revenues', 'revenueTypes', 'total'));
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('date_from')) {
            $query->whereHas('revenueCollection', function ($q) use ($request) {
                $q->whereDate('collection_date', '>=', $request->date_from);
            });
        }

        if ($request->filled('date_to')) {
            $query->whereHas('revenueCollection', function ($q) use ($request) {
                $q->whereDate('collection_date', '<=', $request->date_to);
            });
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('beneficiary')) {
            $query->where('beneficiary', $request->beneficiary);
        }

        if ($request->filled('revenue_type')) {
            $query->where('revenue_type_id', $request->revenue_type);
        }
    }

    public function create()
    {
        $revenueTypes = RevenueType::orderBy('name')->get();

        return view('staff.revenue.create', compact('revenueTypes'));
    }

    public function store(StoreRevenueRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $collection = RevenueCollection::create([
                'collection_date' => $validated['collection_date'],
            ]);

            foreach ($validated['revenues'] as $entry) {
                Revenue::create([
                    'revenue_collection_id' => $collection->id,
                    'revenue_type_id' => $validated['revenue_type_id'],
                    'name' => isset($entry['name']) ? ucwords($entry['name']) : null,
                    'beneficiary' => $validated['beneficiary'],
                    'payment_method' => $validated['payment_method'],
                    'amount' => $entry['amount'],
                ]);
            }
        });

        $count = count($validated['revenues']);

        return redirect()->route('staff.revenues.index')
            ->with('success', $count === 1 ? 'Revenue saved' : "{$count} revenues saved");
    }

    public function edit(Revenue $revenue)
    {
        $revenue->load(['revenueCollection', 'creator', 'updater']);
        $revenueTypes = RevenueType::withTrashed()
            ->where(fn($q) => $q->whereNull('deleted_at')->orWhere('id', $revenue->revenue_type_id))
            ->orderBy('name')
            ->get();

        return view('staff.revenue.edit', compact('revenue', 'revenueTypes'));
    }

    public function update(UpdateRevenueRequest $request, Revenue $revenue)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $revenue) {
            $this->changeCollectionDate($revenue, $validated['collection_date']);
            unset($validated['collection_date']);

            $revenue->update($validated);
        });

        return redirect()->route('staff.revenues.index')->with('success', 'Revenue updated');
    }

    /**
     * Correct the date of one revenue without moving the others saved in the same collection.
     */
    private function changeCollectionDate(Revenue $revenue, string $date): void
    {
        $collection = $revenue->revenueCollection;

        if ($collection->collection_date->toDateString() === $date) {
            return;
        }

        $isShared = Revenue::withTrashed()
            ->where('revenue_collection_id', $collection->id)
            ->whereKeyNot($revenue->id)
            ->exists();

        if ($isShared) {
            $revenue->revenue_collection_id = RevenueCollection::create(['collection_date' => $date])->id;
        } else {
            $collection->update(['collection_date' => $date]);
        }
    }

    public function archived(Request $request)
    {
        $query = Revenue::onlyTrashed()->with(['revenueCollection', 'revenueType', 'archiver']);
        $this->applyFilters($query, $request);

        $revenues = $query->orderByDesc('deleted_at')->paginate(10)->withQueryString();
        $revenueTypes = RevenueType::orderBy('name')->pluck('name', 'id');

        return view('staff.revenue.archive', compact('revenues', 'revenueTypes'));
    }

    public function archive(Revenue $revenue)
    {
        // Only this revenue. Others in the same collection stay active.
        $revenue->delete();

        return redirect()->route('staff.revenues.index')->with('success', 'Revenue archived');
    }

    public function restore($id)
    {
        $revenue = Revenue::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($revenue) {
            $revenue->restore();

            if ($revenue->revenueCollection?->trashed()) {
                $revenue->revenueCollection->restore();
            }
        });

        return redirect()->route('staff.revenues.archived')->with('success', 'Revenue restored');
    }

    public function forceDelete($id)
    {
        $revenue = Revenue::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($revenue) {
            $collection = $revenue->revenueCollection;
            $revenue->forceDelete();

            // The collection goes only when nothing else is saved in it.
            if ($collection && ! $collection->revenues()->withTrashed()->exists()) {
                $collection->forceDelete();
            }
        });

        return redirect()->route('staff.revenues.archived')->with('success', 'Revenue permanently deleted');
    }
}
