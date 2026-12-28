<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Services\Posterity\PosterityNotificationService;
use App\Models\Posterity\PosterityAttendanceNotification;
use Illuminate\Http\Request;

/**
 * The emails to guardians about attendance.
 */
class PosterityNotificationController extends Controller
{
    public function __construct(private PosterityNotificationService $notificationService) {}

    public function index(Request $request)
    {
        return view('posterity.notifications.index', ['notifications' => $this->notificationService->getPaginatedNotifications($request)]);
    }

    public function resend(PosterityAttendanceNotification $notification)
    {
        $problem = $this->notificationService->resend($notification);

        return redirect()->route('posterity.notifications.index')
            ->with($problem ? 'error' : 'success', $problem ?? 'The email is being sent. Reload the page to see the result.');
    }
}
