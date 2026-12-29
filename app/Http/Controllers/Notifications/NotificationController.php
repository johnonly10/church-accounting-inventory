<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Services\Notifications\NotificationService;
use App\Http\Services\Notifications\ReminderService;
use Illuminate\Http\Request;

// Everyone who is signed in, only for their own notifications
class NotificationController extends Controller
{
    public function __construct(private NotificationService $notifications) {}

    public function index(Request $request)
    {
        return view('notifications.index', ['notifications' => $this->notifications->paginate($request->user(), $request)]);
    }

    // For the bell
    public function latest(Request $request, ReminderService $reminders)
    {
        $reminders->sendSometimes();

        return response()->json($this->notifications->latest($request->user()));
    }

    public function open(Request $request, string $notice)
    {
        return redirect($this->notifications->open($request->user(), $notice));
    }

    public function update(Request $request, string $notice)
    {
        $this->notifications->setRead($request->user(), $notice, $request->boolean('read', true));

        return $this->done($request);
    }

    public function readAll(Request $request)
    {
        $this->notifications->readAll($request->user());

        return $this->done($request, 'All notifications are marked as read');
    }

    public function destroy(Request $request, string $notice)
    {
        $this->notifications->delete($request->user(), $notice);

        return $this->done($request, 'Notification deleted');
    }

    public function destroyRead(Request $request)
    {
        $this->notifications->deleteRead($request->user());

        return $this->done($request, 'Read notifications deleted');
    }

    // The bell gets the new list, the page goes back
    private function done(Request $request, ?string $message = null)
    {
        if ($request->expectsJson()) {
            return response()->json($this->notifications->latest($request->user()));
        }

        return $message ? back()->with('toast', $message) : back();
    }
}
