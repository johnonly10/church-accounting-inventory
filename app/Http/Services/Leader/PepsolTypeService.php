<?php

namespace App\Http\Services\Leader;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Leader\PepsolType;
use Illuminate\Http\Request;

class PepsolTypeService
{
    use ManagesRecords;

    protected function model(): string
    {
        return PepsolType::class;
    }

    public function getPaginatedTypes(Request $request)
    {
        return $this->applyFilters(PepsolType::query(), $request)->orderBy('id')->paginate(10)->withQueryString();
    }

    public function getArchivedTypes(Request $request)
    {
        return $this->applyFilters(PepsolType::onlyTrashed(), $request)->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    protected function applyFilters($query, Request $request)
    {
        return $query->when($request->filled('search'), function ($query) use ($request) {
            $search = '%' . $request->input('search') . '%';

            $query->where(fn($q) => $q->where('name', 'like', $search)->orWhere('code', 'like', $search));
        });
    }
}
