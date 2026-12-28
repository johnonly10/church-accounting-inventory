<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Security\AuditLogger;
use App\Models\Posterity\PosterityParticipant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PosterityParticipantService
{
    public function __construct(private AuditLogger $audit) {}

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
        $child = PosterityParticipant::create($data + ['guardian_id' => $guardian->id]);
        $this->rememberConsent($child, $data);

        return $child;
    }

    public function update(PosterityParticipant $participant, array $data): void
    {
        $participant->update($data);
        $this->rememberConsent($participant, $data);
    }

    private function rememberConsent(PosterityParticipant $child, array $data): void
    {
        if ($data['health_consent'] ?? false) {
            $this->audit->log('consent.given', $child, ['for' => 'medical notes', 'version' => config('privacy.version')]);
        }
    }
}
