<?php

namespace App\Notifications\Media;

use App\Models\Media\MediaAssignment;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MediaAssignmentNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public MediaAssignment $assignment) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->assignment->occasion();

        $mail = $this->warmMail($notifiable)
            ->subject("Media assignment: {$event->name}")
            ->line("We are happy to share that you will serve with the media team at **{$event->name}**. Your duty: **{$this->assignment->duty}**.")
            ->line($event->schedule() . ($event->location ? ", {$event->location}" : ''));

        if ($this->assignment->notes) {
            $mail->line($this->assignment->notes);
        }

        return $this->askToTellUs($mail)
            ->line('Thank you for using your talents to share the message of God. You are a blessing to our church family!');
    }

    public function toSite(User $user): ?Notice
    {
        $event = $this->assignment->occasion();

        return new Notice('ministry', "Media team at {$event->name}", "Your duty: {$this->assignment->duty}. {$event->schedule()}. Thank you for serving!", Notice::schedule($user), "media.{$this->assignment->id}");
    }
}
