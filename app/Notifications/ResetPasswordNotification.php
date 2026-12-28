<?php

namespace App\Notifications;

use App\Notifications\Concerns\WarmEmail;
use App\Support\SiteUrl;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    use WarmEmail;

    public function toMail($notifiable): MailMessage
    {
        $minutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return $this->warmMail($notifiable)
            ->subject('Reset your password')
            ->line('We received a request to reset the password of your account. We are happy to help you back in.')
            ->action('Choose a new password', SiteUrl::to(route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()], false)))
            ->line("The button works once, for {$minutes} minutes. If you did not ask for this, your password stays the same and you can leave this email as it is.");
    }
}
