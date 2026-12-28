<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Shared\NotificationSender;
use App\Models\Posterity\PosterityAttendance;
use App\Models\Posterity\PosterityAttendanceNotification;
use App\Notifications\Posterity\PosterityAttendanceAbsentNotification;
use App\Notifications\Posterity\PosterityAttendancePresentNotification;
use Illuminate\Http\Request;

/**
 * Emails to guardians about attendance. Each one is recorded, so an admin can see which did not arrive.
 */
class PosterityNotificationService
{
    public function __construct(private NotificationSender $sender) {}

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
    }

    /**
     * Try an email again. Not when it arrived, and not when the child was marked differently since.
     */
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
            $notification = $record->attendance_status === 'present'
                ? new PosterityAttendancePresentNotification($record->attendance)
                : new PosterityAttendanceAbsentNotification($record->attendance);

            // Stays failed when sending stops halfway.
            $record->update(['state' => 'failed']);
            $record->user->notify($notification);
            $record->update(['state' => 'sent', 'sent_at' => now()]);
        });
    }
}
