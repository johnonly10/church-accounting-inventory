<?php

namespace App\Http\Services\Shared\Ministry;

use App\Mail\ApplicationUpdated;
use App\Models\Staff\Ministry;
use App\Models\User;
use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * The applications of members who want to join a ministry. Each ministry extends this and names its role.
 */
abstract class MinistryApplicationService
{
    abstract public function role(): string;

    public function ministry(): Ministry
    {
        return Ministry::forRole($this->role());
    }

    public function opening(): MinistryOpening
    {
        return MinistryOpening::firstOrNew(['ministry_id' => $this->ministry()->id]);
    }

    public function saveOpening(array $data): void
    {
        $this->opening()->fill($data)->save();
    }

    public function countActive(): int
    {
        return MinistryApplication::active()->where('ministry_id', $this->ministry()->id)->count();
    }

    /**
     * The line for the "Waiting for you" list of a dashboard.
     */
    public function todo(): array
    {
        return [$this->countActive(), 'application is open', 'applications are open', route(strtolower($this->role()) . '.applications.index')];
    }

    /**
     * The ones that wait for an answer come first, the oldest at the top.
     */
    public function getPaginatedApplications(Request $request)
    {
        return MinistryApplication::with('user.ministry')
            ->where('ministry_id', $this->ministry()->id)
            ->when($request->filled('search'), fn($query) => $query->whereHas('user', fn($user) => $user
                ->where(fn($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%"))))
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->input('status')))
            ->orderByRaw("CASE WHEN status IN ('pending', 'interview') THEN 0 ELSE 1 END")
            ->orderByRaw("CASE WHEN status IN ('pending', 'interview') THEN id END")
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * People who can interview.
     */
    public function team()
    {
        return User::servingIn($this->role())->orderBy('name')->pluck('name', 'id');
    }

    public function setInterview(MinistryApplication $application, array $data): ?string
    {
        return $this->answer($application, function ($application) use ($data) {
            $application->update($data + ['status' => 'interview']);

            return null;
        });
    }

    /**
     * Put the member in the ministry and take one slot.
     */
    public function accept(MinistryApplication $application, User $admin, ?string $reply): ?string
    {
        return $this->answer($application, function ($application) use ($admin, $reply) {
            $opening = MinistryOpening::where('ministry_id', $application->ministry_id)->lockForUpdate()->first();

            if (!$opening || $opening->slots < 1) {
                return 'There are no slots left. Add slots on the Applications page first.';
            }

            $opening->decrement('slots');
            $application->user->update(['ministry_id' => $application->ministry_id]);
            $this->decide($application, 'accepted', $admin, $reply);

            return null;
        });
    }

    public function decline(MinistryApplication $application, User $admin, ?string $reply): ?string
    {
        return $this->answer($application, function ($application) use ($admin, $reply) {
            $this->decide($application, 'declined', $admin, $reply);

            return null;
        });
    }

    /**
     * Email the applicant what is saved now. False when nothing reached them; the saved answer stays.
     */
    public function notify(MinistryApplication $application): bool
    {
        // These mailers only write to a file.
        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return false;
        }

        try {
            $application = $application->fresh(['user', 'ministry', 'interviewer']);
            Mail::to($application->user->email)->send(new ApplicationUpdated($application));
        } catch (\Throwable $e) {
            report($e);

            return false;
        }

        return true;
    }

    private function decide(MinistryApplication $application, string $status, User $admin, ?string $reply): void
    {
        $application->update([
            'status' => $status,
            'reply' => $reply,
            'decided_by' => $admin->id,
            'decided_at' => now(),
        ]);
    }

    /**
     * Run a change on an application that still waits. Returns why it could not be done, or null when it worked.
     * The lock stops two admins, or an admin and the member, from answering at the same moment.
     */
    private function answer(MinistryApplication $application, Closure $change): ?string
    {
        return DB::transaction(function () use ($application, $change) {
            $current = MinistryApplication::lockForUpdate()->findOrFail($application->id);

            return $current->isActive() ? $change($current) : 'This application was already answered or cancelled.';
        });
    }
}
