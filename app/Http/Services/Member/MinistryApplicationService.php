<?php

namespace App\Http\Services\Member;

use App\Http\Services\Shared\NotificationSender;
use App\Mail\ApplicationUpdated;
use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * The member's side of joining a ministry.
 */
class MinistryApplicationService
{
    public function __construct(private NotificationSender $sender) {}

    /**
     * What the profile page shows about joining.
     */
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

    /**
     * Returns why the member cannot apply, or null when the application was sent.
     * One application at a time, because a member belongs to one ministry. The member gets an email that it arrived.
     */
    public function apply(User $user, array $data): ?string
    {
        $application = null;

        $problem = DB::transaction(function () use ($user, $data, &$application) {
            // Two quick clicks wait for each other here, so only one application is made.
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
            $this->sender->later(fn() => Mail::to($user->email)->send(new ApplicationUpdated($application)));
        }

        return $problem;
    }

    public function withdraw(User $user): bool
    {
        return MinistryApplication::active()->where('user_id', $user->id)->update(['status' => 'withdrawn']) > 0;
    }

    private function latest(User $user): ?MinistryApplication
    {
        return MinistryApplication::with(['interviewer', 'ministry'])->where('user_id', $user->id)->latest('id')->first();
    }
}
