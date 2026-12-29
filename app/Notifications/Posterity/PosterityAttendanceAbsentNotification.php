<?php

namespace App\Notifications\Posterity;

use App\Models\Posterity\PosterityAttendance;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PosterityAttendanceAbsentNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public PosterityAttendance $attendance) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->attendance->registration->event;
        $child = $this->attendance->registration->participant->name;

        $contact = implode(' or ', array_filter([config('church.phone'), config('church.email')]));

        return $this->warmMail($notifiable)
            ->subject("{$child} is not in the event: {$event->name}")
            ->line("We want to let you know that **{$child} is not in the event {$event->name}**, at {$event->location}.")
            ->line("**If {$child} should be here, or if something happened, please contact us right away" . ($contact ? ": {$contact}" : ' by answering this email') . '.**')
            ->line('Checked on ' . $this->attendance->updated_at->format('F j, Y, g:i A') . '.')
            ->line("If {$child} is at home with you, all is well. We missed you today and we hope to see you both soon.");
    }

    public function toSite(User $user): ?Notice
    {
        $event = $this->attendance->registration->event;

        return new Notice('event', "Your child is not in the event: {$event->name}", 'If your child should be there, please contact us right away. If your child is at home with you, all is well.',
            route('contact.index', absolute: false), "attendance.{$this->attendance->id}", 'warning');
    }
}
