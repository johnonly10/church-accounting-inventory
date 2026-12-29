<?php

namespace App\Notifications\Maintenance;

use App\Models\Maintenance\MaintenanceTask;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\ChurchWebsite;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceTaskNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public MaintenanceTask $task) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = $this->warmMail($notifiable)
            ->subject(($this->task->priority === 'urgent' ? 'Urgent maintenance' : 'Maintenance') . ": {$this->task->title}")
            ->line("We would be grateful for your help with this maintenance task: **{$this->task->title}**.");

        foreach (array_filter([
            $this->task->location ? "Place: {$this->task->location}" : null,
            $this->task->due_at ? 'Finish before ' . $this->task->due_at->format('l, F j, Y, g:i A') : null,
            $this->task->description,
        ]) as $line) {
            $mail->line($line);
        }

        $this->askToTellUs($mail)
            ->line("Thank you for caring for God's house with willing hands!");

        return $notifiable->roletype === 'MEMBER'
            ? $mail->action('See my tasks', ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']))
            : $mail;
    }

    public function toSite(User $user): ?Notice
    {
        return new Notice('ministry', "Maintenance task: {$this->task->title}",
            ($this->task->due_at ? 'Finish before ' . $this->task->due_at->format('l, F j, g:i A') . '. ' : '') . 'Thank you for your help!',
            Notice::schedule($user), "maintenance-task.{$this->task->id}", $this->task->priority === 'urgent' ? 'warning' : 'info');
    }
}
