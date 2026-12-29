<?php

namespace App\Http\Services\Member;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Shared\NotificationSender;
use App\Mail\ApplicationUpdated;
use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Models\Staff\Ministry;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MinistryApplicationService
{
    public function __construct(private NotificationSender $sender, private SiteNotifier $notifier) {}

    // What the profile page shows about joining
    public function overview(User $user): array
    {
        $ministries = Ministry::withApplications()->keyBy('id');
        $openings = MinistryOpening::whereIn('ministry_id', $ministries->keys())->get()->keyBy('ministry_id');
        $application = $this->latest($user);

        return [
            'joined' => $ministries->get($user->ministry_id),
            'application' => $application,
            'canApply' => !$application?->isActive(),
            'joinable' => $ministries->except(array_filter([$user->ministry_id]))->map(fn($ministry) => (object) [
                'ministry' => $ministry,
                'opening' => $openings->get($ministry->id) ?? new MinistryOpening(),
            ])->sortBy('ministry.name'),
        ];
    }

    // Returns an error message, or null when sent. Only one application at a time
    public function apply(User $user, array $data): ?string
    {
        $application = null;

        $problem = DB::transaction(function () use ($user, $data, &$application) {
            // Two quick clicks wait for each other here, so only one application is made
            $user = User::lockForUpdate()->findOrFail($user->id);

            $problem = match (true) {
                $user->ministry_id === (int) $data['ministry_id'] => 'You are already in this ministry.',
                (bool) $this->latest($user)?->isActive() => 'You already sent an application. Cancel it first to apply to another ministry.',
                default => MinistryOpening::firstOrNew(['ministry_id' => $data['ministry_id']])->closedReason(),
            };

            if (!$problem) {
                $application = MinistryApplication::create($data + ['user_id' => $user->id]);
            }

            return $problem;
        });

        if ($application) {
            $ministry = $application->ministry;
            $this->notifier->tell([$user], new Notice('ministry', "Your application to {$ministry->name} was sent", 'Thank you for your willing heart! We will tell you here when there is news.', Notice::schedule($user), "application.{$application->id}", 'success', true));
            $this->tellAdmins($application, 'New application', "{$user->name} would like to join {$ministry->name}.");
            $this->sender->later(fn() => Mail::to($user->email)->send(new ApplicationUpdated($application)));
        }

        return $problem;
    }

    public function withdraw(User $user): bool
    {
        $applications = MinistryApplication::active()->with('ministry')->where('user_id', $user->id)->get();

        if (!MinistryApplication::active()->whereKey($applications->modelKeys())->update(['status' => 'withdrawn'])) {
            return false;
        }

        foreach ($applications as $application) {
            $this->tellAdmins($application, 'Application cancelled', "{$user->name} cancelled the application to {$application->ministry->name}.");
        }

        return true;
    }

    private function tellAdmins(MinistryApplication $application, string $title, string $text): void
    {
        $role = $application->ministry->roletype;

        $this->notifier->tellRole($role, new Notice('ministry', $title, $text, route(strtolower($role) . '.applications.show', $application, false), "application.{$application->id}"));
    }

    private function latest(User $user): ?MinistryApplication
    {
        return MinistryApplication::with(['interviewer', 'ministry'])->where('user_id', $user->id)->latest('id')->first();
    }
}
