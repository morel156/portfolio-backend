<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notification email envoyée à l'admin quand un visiteur s'inscrit à la
 * newsletter. Mise en file (queue "database") : la réponse du formulaire
 * reste instantanée, le worker envoie l'email en arrière-plan.
 */
class NewSubscriberMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public string $subscriberEmail)
    {
        $this->onConnection('database');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvel abonné à la newsletter — ' . $this->subscriberEmail,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-subscriber',
            with: ['subscriberEmail' => $this->subscriberEmail],
        );
    }
}
