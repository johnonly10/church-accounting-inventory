<?php

namespace App\Notifications\Security;

use App\Notifications\Concerns\WarmEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SecurityAlertNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public string $message) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->warmMail($notifiable)
            ->subject('Please have a look at the church website')
            ->line('Thank you for watching over our church family. The website noticed something that may need your attention:')
            ->line("**{$this->message}**")
            ->line('It may be nothing serious. When you have a moment, please sign in and open "Activity log" to see more. This email leaves out names and details to protect everyone.');
    }
}
