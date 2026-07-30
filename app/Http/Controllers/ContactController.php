<?php

namespace App\Http\Controllers;

use App\Mail\ContactAdminMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot : un bot remplit ce champ caché → on fait comme si tout allait bien.
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Message envoyé avec succès'], 201);
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'nullable|string|max:50',
                'subject' => 'nullable|string|max:255',
                'message' => 'required|string',
            ]);

            $validated['ip'] = $request->ip();
            $validated['status'] = 'unread';

            Contact::create($validated);

            // Notifie l'admin par email — mis en FILE (queue database) pour que la
            // réponse du formulaire soit instantanée : le worker du conteneur envoie
            // l'email en arrière-plan. N'empêche jamais l'enregistrement du message.
            $this->notifyAdmin($validated);

            return response()->json(['message' => 'Message envoyé avec succès'], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Contact store error: ' . $e->getMessage());
            return response()->json(['error' => 'Une erreur est survenue'], 500);
        }
    }

    /**
     * Met en file l'email de notification admin pour chaque nouveau message.
     * Toute erreur est capturée : le message reste enregistré quoi qu'il arrive.
     */
    protected function notifyAdmin(array $data): void
    {
        $admin = config('mail.from.address');
        if (empty($admin)) {
            return;
        }

        try {
            Mail::to($admin)->queue(new ContactAdminMail($data));
        } catch (\Throwable $e) {
            Log::warning('Contact notif email failed: ' . $e->getMessage());
        }
    }
}
