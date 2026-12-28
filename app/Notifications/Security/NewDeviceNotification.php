<?php

namespace App\Notifications\Security;

use App\Notifications\Concerns\WarmEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class NewDeviceNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public string $device, public Carbon $at) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->warmMail($notifiable)
            ->subject('A new sign-in to your church account')
            ->line('We care about keeping your account safe, so we want to let you know about a sign-in from a device we have not seen before.')
            ->line("**{$this->device}**, {$this->at->format('l, F j, Y, g:i A')}")
            ->line('If this was you, all is well and there is nothing to do. If it was not, please reset your password right away with "Forgot password" on the sign-in page, and tell a pastor.');
    }
}
