<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notification email envoyée à l'admin quand un visiteur soumet le
 * formulaire de contact. Mise en file (queue "database") pour que la
 * réponse HTTP du formulaire reste instantanée — le worker du conteneur
 * envoie l'email en arrière-plan.
 */
class ContactAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public array $data)
    {
        // File "database" imposée : traitée par le worker du conteneur,
        // quelle que soit la valeur de QUEUE_CONNECTION chez l'hébergeur.
        $this->onConnection('database');
    }

    public function envelope(): Envelope
    {
        $subject = ($this->data['subject'] ?? '') !== ''
            ? $this->data['subject']
            : ($this->data['name'] ?? 'Portfolio');

        return new Envelope(
            subject: 'Nouveau message de contact — ' . $subject,
            replyTo: [new Address($this->data['email'], $this->data['name'] ?? null)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-admin',
            with: ['data' => $this->data],
        );
    }
}
