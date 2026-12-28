<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CategoryService
{
    use ManagesRecords;

    protected function model(): string
    {
        return Category::class;
    }

    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return $query;
    }

    public function getPaginatedCategories(Request $request)
    {
        $query = Category::query();
        $query = $this->applyFilters($query, $request);
        return $query->orderBy('code')->paginate(10)->withQueryString();
    }

    public function getArchivedCategories(Request $request)
    {
        $query = Category::onlyTrashed();
        $query = $this->applyFilters($query, $request);
        return $query->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    protected function isInUse(Model $record): bool
    {
        return $record->expenses()->withTrashed()->exists();
    }

    /**
     * Everything that can be chosen, plus the record's own choice when it has been archived since.
     */
    public function selectable(?int $current = null)
    {
        return Category::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->orWhere('id', $current))
            ->orderBy('code')
            ->get();
    }

    /**
     * Choices for the filters, such as "101 - Supplies".
     */
    public function options()
    {
        return Category::orderBy('code')->get()
            ->mapWithKeys(fn($category) => [$category->id => $category->code . ' - ' . $category->name]);
    }
}
