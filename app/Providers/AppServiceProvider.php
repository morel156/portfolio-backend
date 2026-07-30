<?php

namespace App\Providers;

use App\Mail\Transport\BrevoApiTransport;
use App\Models\BlogPost;
use App\Observers\BlogPostObserver;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Notifie les abonnés à la newsletter dès qu'un article est publié.
        BlogPost::observe(BlogPostObserver::class);

        // Transport "brevo" : envoi via l'API HTTPS de Brevo, car Render
        // bloque les connexions SMTP sortantes (voir BrevoApiTransport).
        Mail::extend('brevo', function () {
            $key = (string) config('services.brevo.key');

            if ($key === '') {
                throw new \RuntimeException(
                    'BREVO_API_KEY manquante : ajoutez la clé API Brevo (app.brevo.com → SMTP & API) aux variables d\'environnement.'
                );
            }

            return new BrevoApiTransport($key);
        });
    }
}
