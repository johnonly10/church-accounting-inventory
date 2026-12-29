<?php

namespace App\Notifications\Posterity;

use App\Models\Posterity\PosterityAttendance;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PosterityAttendancePresentNotification extends Notification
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

        return $this->warmMail($notifiable)
            ->subject("{$child} is in the event: {$event->name}")
            ->line("We are happy to let you know that **{$child} is in the event {$event->name}**, at {$event->location}.")
            ->line('Checked on ' . $this->attendance->updated_at->format('F j, Y, g:i A') . '.')
            ->line("The event is until {$event->ends_at->format('g:i A')}. Thank you for trusting us with {$child}. God bless your family!");
    }

    public function toSite(User $user): ?Notice
    {
        $event = $this->attendance->registration->event;

        return new Notice('event', "Your child is in the event: {$event->name}", 'Checked on ' . $this->attendance->updated_at->format('F j, g:i A') . '. God bless your family!',
            route('member.posterity.index', absolute: false), "attendance.{$this->attendance->id}", 'success');
    }
}
