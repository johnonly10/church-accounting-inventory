<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\Expense;
use Illuminate\Http\Request;

class ExpenseService
{
    use ManagesRecords;

    protected function model(): string
    {
        return Expense::class;
    }

    /**
     * One page of expenses, with the total of every expense that matches the filters.
     */
    public function getPaginatedExpenses(Request $request): array
    {
        $query = $this->applyFilters(Expense::with('category'), $request);

        return [
            'total' => (clone $query)->sum('amount'),
            'expenses' => $query->orderByDesc('date')->orderByDesc('id')->paginate(10)->withQueryString(),
        ];
    }

    public function getArchivedExpenses(Request $request)
    {
        return $this->applyFilters(Expense::onlyTrashed()->with(['category', 'archiver']), $request)
            ->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();
    }

    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('category_code')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('code', $request->category_code);
            });
        }

        if ($request->filled('paid')) {
            $query->where('paid', $request->paid);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        return $query;
    }
}
