<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeSubscriber extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public NewsletterSubscriber $subscriber)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to the Ufanisi Family! 🌱',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome-subscriber',
            with: [
                'name' => $this->subscriber->name ?? 'Friend',
                'verifyUrl' => url("/api/newsletter/verify/{$this->subscriber->token}"),
                'unsubscribeUrl' => url("/api/newsletter/unsubscribe/{$this->subscriber->token}"),
            ],
        );
    }
}
