<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Shared\NotificationSender;
use App\Models\Posterity\PosterityAttendance;
use App\Models\Posterity\PosterityAttendanceNotification;
use App\Notifications\Posterity\PosterityAttendanceAbsentNotification;
use App\Notifications\Posterity\PosterityAttendancePresentNotification;
use Illuminate\Http\Request;

// Every email is recorded, so failed ones can be found
class PosterityNotificationService
{
    public function __construct(private NotificationSender $sender, private SiteNotifier $site) {}

    public function getPaginatedNotifications(Request $request)
    {
        return PosterityAttendanceNotification::with(['user', 'attendance.registration' => ['event', 'participant']])
            ->when($request->filled('search'), fn($query) => $query
                ->whereHas('attendance.registration.participant', fn($child) => $child->where('name', 'like', "%{$request->search}%")))
            ->when($request->filled('state'), fn($query) => $query->where('state', $request->input('state')))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function countFailed(): int
    {
        return PosterityAttendanceNotification::where('state', 'failed')->count();
    }

    public function tell(PosterityAttendance $attendance): void
    {
        $this->deliver($attendance->notifications()->create([
            'user_id' => $attendance->registration->participant->guardian_id,
            'attendance_status' => $attendance->status,
        ]));

        $this->site->tell([$attendance->registration->participant->guardian], $this->notification($attendance, $attendance->status)->toSite(...));
    }

    // Skipped when it already arrived or the child was marked differently
    public function resend(PosterityAttendanceNotification $record): ?string
    {
        if ($record->state === 'sent') {
            return 'This email was already sent.';
        }

        if ($record->attendance_status !== $record->attendance->status) {
            return 'The attendance was corrected after this email, so it is not sent again.';
        }

        $record->update(['state' => 'waiting']);
        $this->deliver($record);

        return null;
    }

    private function deliver(PosterityAttendanceNotification $record): void
    {
        $this->sender->later(function () use ($record) {
            // Stays failed when sending stops halfway
            $record->update(['state' => 'failed']);
            $record->user->notify($this->notification($record->attendance, $record->attendance_status));
            $record->update(['state' => 'sent', 'sent_at' => now()]);
        });
    }

    private function notification(PosterityAttendance $attendance, string $status): PosterityAttendancePresentNotification|PosterityAttendanceAbsentNotification
    {
        return $status === 'present'
            ? new PosterityAttendancePresentNotification($attendance)
            : new PosterityAttendanceAbsentNotification($attendance);
    }
}
