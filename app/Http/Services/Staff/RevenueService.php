<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\Revenue;
use App\Models\Staff\RevenueCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueService
{
    use ManagesRecords;

    protected function model(): string
    {
        return Revenue::class;
    }

    /**
     * One page of revenues, with the total of every revenue that matches the filters.
     */
    public function getPaginatedRevenues(Request $request): array
    {
        $query = $this->applyFilters(Revenue::with(['revenueCollection', 'revenueType']), $request);

        return [
            'total' => (clone $query)->sum('amount'),
            'revenues' => $query
                ->orderByDesc(
                    RevenueCollection::withTrashed()
                        ->select('collection_date')
                        ->whereColumn('revenue_collections.id', 'revenues.revenue_collection_id')
                )
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
        ];
    }

    public function getArchivedRevenues(Request $request)
    {
        return $this->applyFilters(Revenue::onlyTrashed()->with(['revenueCollection', 'revenueType', 'archiver']), $request)
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Save every revenue entered on the form in one collection. Returns how many were saved.
     */
    public function createCollection(array $data): int
    {
        DB::transaction(function () use ($data) {
            $collection = RevenueCollection::create([
                'collection_date' => $data['collection_date'],
            ]);

            foreach ($data['revenues'] as $entry) {
                Revenue::create([
                    'revenue_collection_id' => $collection->id,
                    'revenue_type_id' => $data['revenue_type_id'],
                    'name' => isset($entry['name']) ? ucwords($entry['name']) : null,
                    'beneficiary' => $data['beneficiary'],
                    'payment_method' => $data['payment_method'],
                    'amount' => $entry['amount'],
                ]);
            }
        });

        return count($data['revenues']);
    }

    public function update(Model $record, array $data): Model
    {
        DB::transaction(function () use ($data, $record) {
            $this->changeCollectionDate($record, $data['collection_date']);
            unset($data['collection_date']);

            $record->update($data);
        });

        return $record;
    }

    public function restore($id): void
    {
        $revenue = $this->findArchived($id);

        DB::transaction(function () use ($revenue) {
            $revenue->restore();

            if ($revenue->revenueCollection?->trashed()) {
                $revenue->revenueCollection->restore();
            }
        });
    }

    public function forceDelete($id): bool
    {
        $revenue = $this->findArchived($id);

        DB::transaction(function () use ($revenue) {
            $collection = $revenue->revenueCollection;

            $revenue->forceDelete();

            // The collection goes only when nothing else is saved in it.
            if ($collection && ! $collection->revenues()->withTrashed()->exists()) {
                $collection->forceDelete();
            }
        });

        return true;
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

    protected function applyFilters($query, Request $request)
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

        return $query;
    }
}
