<?php

namespace App\Notifications;

use App\Notifications\Concerns\WarmEmail;
use App\Support\SiteUrl;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends Notification
{
    use Queueable, WarmEmail;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->warmMail($notifiable)
            ->subject('Welcome! Please confirm your email address')
            ->line('We are so glad to have you with us. Please press the button, so we know this email address is really yours.')
            ->action('Confirm my email address', self::link($notifiable))
            ->line('The button works for 24 hours. If you did not make an account with us, you can leave this email as it is.');
    }

    public static function link(object $user): string
    {
        return SiteUrl::to(URL::temporarySignedRoute('verification.verify', now()->addDay(), [
            'id' => $user->getKey(),
            'hash' => hash('sha256', $user->getEmailForVerification()),
        ], absolute: false));
    }
}
