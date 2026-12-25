<?php

namespace App\Notifications\Dance;

use App\Models\Dance\DanceAssignment;
use App\Notifications\Concerns\WarmEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DanceAssignmentNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public DanceAssignment $assignment) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->assignment->musicEvent;
        $song = $this->assignment->lineup?->song->title;

        $mail = $this->warmMail($notifiable)
            ->subject("Dance assignment: {$event->name}")
            ->line("We are happy to share that you will dance at **{$event->name}**" . ($song ? ", song: {$song}." : '.'))
            ->line($event->schedule() . ($event->location ? ", {$event->location}" : ''));

        return $this->askToTellUs($mail)
            ->line('Thank you for worshipping God through dance. May every step bring glory to Him!');
    }
}
