<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Staff\Signature;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SignatureService
{
    use ManagesRecords;

    protected function model(): string
    {
        return Signature::class;
    }

    public function getPaginatedSignatures(Request $request)
    {
        return $this->applyFilters(Signature::with('position'), $request)
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function getArchivedSignatures(Request $request)
    {
        return $this->applyFilters(Signature::onlyTrashed()->with('position'), $request)
            ->orderBy('deleted_at', 'desc')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * An unticked box is not sent by the browser, so a missing value means not active.
     */
    public function update(Model $record, array $data): Model
    {
        $record->update(['is_active' => (bool) ($data['is_active'] ?? false)] + $data);

        return $record;
    }

    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('label', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
