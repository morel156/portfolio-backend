<?php

namespace App\Http\Controllers;

use App\Mail\NewSubscriberMail;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    /**
     * Store a newsletter subscription from the footer form.
     */
    public function store(Request $request)
    {
        // Honeypot : un bot remplit ce champ caché → on renvoie un succès muet.
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Merci pour votre inscription !'], 201);
        }

        try {
            $validated = $request->validate([
                'email' => 'required|email|max:255',
            ]);

            $email = strtolower(trim($validated['email']));
            $subscriber = Subscriber::firstOrNew(['email' => $email]);

            // Déjà inscrit et toujours actif → message idempotent.
            if ($subscriber->exists && $subscriber->unsubscribed_at === null) {
                return response()->json(['message' => 'Vous êtes déjà inscrit à la newsletter.'], 200);
            }

            $subscriber->fill([
                'token' => $subscriber->token ?: Str::random(48),
                'ip' => $request->ip(),
                'confirmed' => true,
                'unsubscribed_at' => null, // réactive un ancien désabonné
            ])->save();

            // Notifie l'admin par email — mis en FILE (queue database) : la réponse
            // reste instantanée, le worker envoie l'email en arrière-plan.
            $this->notifyAdmin($email);

            return response()->json(['message' => 'Merci ! Vous êtes bien inscrit à la newsletter.'], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Newsletter subscribe error: ' . $e->getMessage());
            return response()->json(['error' => 'Une erreur est survenue, réessayez.'], 500);
        }
    }

    /**
     * Met en file l'email « nouvel abonné » envoyé à l'admin.
     * Toute erreur est capturée : l'inscription reste enregistrée quoi qu'il arrive.
     */
    protected function notifyAdmin(string $subscriberEmail): void
    {
        $admin = config('mail.from.address');
        if (empty($admin)) {
            return;
        }

        try {
            Mail::to($admin)->queue(new NewSubscriberMail($subscriberEmail));
        } catch (\Throwable $e) {
            Log::warning('Newsletter notif email failed: ' . $e->getMessage());
        }
    }

    /**
     * One-click unsubscribe via the token embedded in each email.
     */
    public function unsubscribe(string $token)
    {
        $subscriber = Subscriber::where('token', $token)->first();

        if ($subscriber && $subscriber->unsubscribed_at === null) {
            $subscriber->update(['unsubscribed_at' => now()]);
        }

        $html = <<<'HTML'
<!doctype html><html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Désabonnement</title></head>
<body style="margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0f172a;color:#e2e8f0;display:flex;min-height:100vh;align-items:center;justify-content:center">
<div style="text-align:center;padding:40px;max-width:480px">
<div style="font-size:48px">✅</div>
<h1 style="font-size:22px;margin:16px 0 8px">Vous êtes désabonné</h1>
<p style="color:#94a3b8;font-size:14px;line-height:1.6">Vous ne recevrez plus les nouveaux articles. Vous pouvez vous réinscrire à tout moment depuis le site.</p>
</div></body></html>
HTML;

        return response($html, 200)->header('Content-Type', 'text/html');
    }
}
