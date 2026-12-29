<?php

namespace App\Http\Services\Shared\Ministry;

use App\Http\Services\Notifications\SiteNotifier;
use App\Mail\ApplicationUpdated;
use App\Models\Staff\Ministry;
use App\Models\User;
use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Support\Notice;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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

    // The line for the "Waiting for you" list of a dashboard
    public function todo(): array
    {
        return [$this->countActive(), 'application is open', 'applications are open', route(strtolower($this->role()) . '.applications.index')];
    }

    // The ones that wait for an answer come first, the oldest at the top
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

    // Put the member in the ministry and take one slot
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

    // Returns false when the email was not sent
    public function notify(MinistryApplication $application): bool
    {
        // These mailers only write to a file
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

    // Returns an error message, or null when it worked. The lock stops two people from answering at once
    private function answer(MinistryApplication $application, Closure $change): ?string
    {
        $problem = DB::transaction(function () use ($application, $change) {
            $current = MinistryApplication::lockForUpdate()->findOrFail($application->id);

            return $current->isActive() ? $change($current) : 'This application was already answered or cancelled.';
        });

        if (!$problem) {
            $this->tellOnSite($application->fresh(['user', 'ministry']));
        }

        return $problem;
    }

    // The applicant, and the other admins of the ministry
    private function tellOnSite(MinistryApplication $application): void
    {
        $name = $application->ministry->name;

        [$title, $text, $level] = match ($application->status) {
            'interview' => [$application->interviewLabel() . " for {$name}", 'We would love to meet you on ' . $application->interview_at?->format('l, F j, Y, g:i A') . '. Please open your profile for the details.', 'info'],
            'accepted' => ["Welcome to {$name}!", 'Your application was accepted. We are so happy to serve God together with you!', 'success'],
            default => ["An answer to your application to {$name}", 'We cannot welcome you to this ministry right now. Thank you for your willing heart. You are a blessing to our church family.', 'info'],
        };

        $notifier = app(SiteNotifier::class);
        $notifier->tell([$application->user], fn(User $user) => new Notice('ministry', $title, $text, Notice::schedule($user), "application.{$application->id}", $level));
        $notifier->tellRole($this->role(), new Notice('ministry', 'Application: ' . $application->statusLabel(), "The application of {$application->user->name} was answered.",
            route(strtolower($this->role()) . '.applications.show', $application, false), "application.{$application->id}"), Auth::user());
    }
}
