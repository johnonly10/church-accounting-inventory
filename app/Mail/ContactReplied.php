<?php

namespace App\Mail;

use App\Models\Leader\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReplied extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Contact $contact, public string $reply)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reply to your message to ' . config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-reply');
    }
}
