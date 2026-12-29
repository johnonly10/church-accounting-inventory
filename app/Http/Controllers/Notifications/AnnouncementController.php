<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notifications\SendAnnouncementRequest;
use App\Http\Services\Notifications\AnnouncementService;

class AnnouncementController extends Controller
{
    public function __construct(private AnnouncementService $announcements) {}

    public function create()
    {
        return view('notifications.announce', ['audiences' => $this->announcements->audiences()]);
    }

    public function store(SendAnnouncementRequest $request)
    {
        $count = $this->announcements->send($request->user(), $request->validated());

        return redirect()->route('announcements.create')->with($count ? 'success' : 'error', $count
            ? 'Announcement sent to ' . number_format($count) . ($count === 1 ? ' person' : ' people')
            : 'Nobody is in this group yet, so nothing was sent.');
    }
}
