<?php

namespace App\Http\Services\Posterity;

use App\Models\Posterity\PosterityParticipant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PosterityParticipantService
{
    public function getPaginatedParticipants(Request $request)
    {
        return PosterityParticipant::with('guardian')
            ->withCount(['registrations' => fn($query) => $query->active()])
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', "%{$request->search}%")
                ->orWhereHas('guardian', fn($guardian) => $guardian->where('name', 'like', "%{$request->search}%"))))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
    }

    public function count(): int
    {
        return PosterityParticipant::count();
    }

    public function childrenOf(User $guardian): Collection
    {
        return PosterityParticipant::where('guardian_id', $guardian->id)->orderBy('name')->get();
    }

    public function create(User $guardian, array $data): PosterityParticipant
    {
        return PosterityParticipant::create($data + ['guardian_id' => $guardian->id]);
    }

    public function update(PosterityParticipant $participant, array $data): void
    {
        $participant->update($data);
    }
}
