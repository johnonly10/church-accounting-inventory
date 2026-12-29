<?php

namespace App\Notifications;

use App\Support\Notice;
use Illuminate\Notifications\Notification;

// A notification in the bell of the website. SiteNotifier sends it
class SiteNotification extends Notification
{
    public function __construct(public Notice $notice) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return $this->notice->toArray();
    }
}
