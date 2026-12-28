<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\Position;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PositionService
{
    use ManagesRecords;

    protected function model(): string
    {
        return Position::class;
    }


    public function getPaginatePosition(Request $request)
    {
        $query = Position::query();
        $query = $this->applyFilters($query, $request);
        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function getArchivePosition(Request $request)
    {
        $query = Position::onlyTrashed();
        $query = $this->applyFilters($query, $request);
        return $query->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    public function applyFilters($query, Request $request)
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
        return $record->signatures()->withTrashed()->exists();
    }

    /**
     * Everything that can be chosen, plus the record's own choice when it has been archived since.
     */
    public function selectable(?int $current = null)
    {
        return Position::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->orWhere('id', $current))
            ->orderBy('name')
            ->get();
    }

    public function options()
    {
        return Position::orderBy('id')->get();
    }
}
