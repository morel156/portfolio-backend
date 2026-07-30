<?php

namespace App\Observers;

use App\Mail\NewBlogPostMail;
use App\Models\BlogPost;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BlogPostObserver
{
    public function created(BlogPost $post): void
    {
        $this->notifySubscribers($post);
    }

    public function updated(BlogPost $post): void
    {
        $this->notifySubscribers($post);
    }

    /**
     * Queue the "new article" announcement once a post becomes published,
     * exactly once (guarded by the notified_at column).
     *
     * Les emails sont mis en FILE (queue database) et envoyés par le worker
     * du conteneur : l'enregistrement dans l'admin reste instantané, même
     * avec beaucoup d'abonnés, et un envoi qui échoue est réessayé (3×).
     */
    protected function notifySubscribers(BlogPost $post): void
    {
        if (! $post->published || $post->notified_at !== null) {
            return;
        }

        $subscribers = Subscriber::active()->get();

        // Marqué AVANT la mise en file : garantit qu'aucun ré-enregistrement
        // de l'article ne re-spamme jamais toute la liste.
        $post->forceFill(['notified_at' => now()])->saveQuietly();

        if ($subscribers->isEmpty()) {
            return;
        }

        $queued = 0;
        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->queue(new NewBlogPostMail($post, $subscriber));
                $queued++;
            } catch (\Throwable $e) {
                // Un abonné qui échoue ne bloque pas les autres.
                Log::error("Newsletter: échec de mise en file pour {$subscriber->email} : " . $e->getMessage());
            }
        }

        Log::info("Newsletter: {$queued} email(s) mis en file pour « {$post->title} ».");
    }
}
