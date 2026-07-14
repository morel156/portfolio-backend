<?php

namespace Tests\Feature;

use App\Mail\NewBlogPostMail;
use App\Models\BlogPost;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class NewsletterOnPublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishing_an_article_sends_mail_to_active_subscribers(): void
    {
        Mail::fake();

        Subscriber::create([
            'email' => 'fan@example.com',
            'token' => Str::random(48),
            'confirmed' => true,
        ]);

        // Créé directement publié → l'observer doit envoyer immédiatement.
        $post = BlogPost::create([
            'title' => 'Mon nouvel article',
            'slug' => 'mon-nouvel-article',
            'category' => 'laravel',
            'excerpt' => 'Extrait',
            'content' => '<p>Contenu</p>',
            'published' => true,
        ]);

        Mail::assertSent(NewBlogPostMail::class, 1);

        // notified_at est renseigné → pas de renvoi au prochain enregistrement.
        $this->assertNotNull($post->fresh()->notified_at);

        $post->update(['title' => 'Titre modifié']);
        Mail::assertSent(NewBlogPostMail::class, 1); // toujours 1, pas de doublon
    }
}
