<?php

namespace App\Notifications\Privacy;

use App\Models\Privacy\PrivacyRequest;
use App\Notifications\Concerns\WarmEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PrivacyRequestReceivedNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public PrivacyRequest $request) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->warmMail($notifiable)
            ->subject("We received your data privacy request ({$this->request->reference})")
            ->line('Thank you for trusting us with your request. It reached the people who take care of it, and they will write to you.')
            ->line("Please keep this number: **{$this->request->reference}**")
            ->line('We may ask you something first to be sure that we are talking with the right person. We will never ask for your password.');
    }
}
