<?php

namespace App\Notifications\Privacy;

use App\Models\Privacy\PrivacyRequest;
use App\Notifications\Concerns\WarmEmail;
use App\Support\SiteUrl;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class ConfirmPrivacyRequestNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public PrivacyRequest $request) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $hours = config('privacy.confirm_hours');

        return $this->warmMail($notifiable)
            ->subject('Please confirm your data privacy request')
            ->line('Thank you for reaching out to us. Your privacy matters, so we first want to be sure that this request comes from you.')
            ->action('Yes, I sent this request', self::link($this->request))
            ->line("The button works for {$hours} hours. If you did not send a request, you can leave this email as it is and nothing will happen.");
    }

    public static function link(PrivacyRequest $request): string
    {
        return SiteUrl::to(URL::temporarySignedRoute('privacy-requests.confirm', now()->addHours(config('privacy.confirm_hours')), ['reference' => $request->reference], absolute: false));
    }
}
