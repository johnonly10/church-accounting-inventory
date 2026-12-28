<?php

namespace App\Mail;

use App\Models\Shared\MinistryApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells an applicant that the application arrived, about the interview, or whether they were accepted.
 */
class ApplicationUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MinistryApplication $application)
    {
    }

    public function envelope(): Envelope
    {
        $ministry = $this->application->ministry->name;

        return new Envelope(subject: match ($this->application->status) {
            'pending' => "We received your application to the {$ministry}",
            'interview' => 'Your ' . strtolower($this->application->interviewLabel()) . " for the {$ministry}",
            'accepted' => "Congratulations! Welcome to the {$ministry}",
            default => "Your application to the {$ministry}",
        });
    }

    public function content(): Content
    {
        return new Content(view: 'emails.application-updated');
    }
}
