<?php

namespace App\Mail;

use App\Models\AppNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly AppNotification $notification)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[FYPair] ' . $this->notification->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.app-notification',
            with: [
                'body' => $this->notification->message,
                'appName' => config('app.name'),
            ],
        );
    }
}
