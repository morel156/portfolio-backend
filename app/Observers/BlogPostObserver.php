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
     * Send the "new article" announcement once a post becomes published,
     * exactly once (guarded by the notified_at column).
     */
    protected function notifySubscribers(BlogPost $post): void
    {
        if (! $post->published || $post->notified_at !== null) {
            return;
        }

        $subscribers = Subscriber::active()->get();
        if ($subscribers->isEmpty()) {
            $post->forceFill(['notified_at' => now()])->saveQuietly();
            return;
        }

        // Envoi IMMÉDIAT (sendNow force l'envoi synchrone même si le Mailable est
        // ShouldQueue) — pas besoin de worker queue:work en arrière-plan.
        // On laisse de la marge de temps pour l'envoi en série.
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $sent = 0;
        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->sendNow(new NewBlogPostMail($post, $subscriber));
                $sent++;
            } catch (\Throwable $e) {
                // Un abonné qui échoue ne bloque pas les autres.
                Log::error("Newsletter: échec envoi à {$subscriber->email} : " . $e->getMessage());
            }
        }

        // Marque comme notifié dès qu'au moins un envoi a réussi (évite les
        // renvois en boucle à chaque ré-enregistrement de l'article).
        if ($sent > 0) {
            $post->forceFill(['notified_at' => now()])->saveQuietly();
        }
    }
}
