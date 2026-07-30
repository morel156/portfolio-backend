<?php

namespace App\Mail;

use App\Models\BlogPost;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBlogPostMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public BlogPost $post,
        public Subscriber $subscriber,
    ) {
        // File "database" imposée : traitée par le worker du conteneur,
        // quelle que soit la valeur de QUEUE_CONNECTION chez l'hébergeur.
        $this->onConnection('database');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvel article : ' . $this->post->title,
        );
    }

    public function content(): Content
    {
        $frontend = rtrim(config('app.frontend_url'), '/');

        return new Content(
            view: 'emails.new-blog-post',
            with: [
                'post' => $this->post,
                'articleUrl' => $frontend . '/blog',
                'unsubscribeUrl' => url('/newsletter/unsubscribe/' . $this->subscriber->token),
            ],
        );
    }
}
