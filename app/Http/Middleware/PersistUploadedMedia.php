<?php

namespace App\Http\Middleware;

use App\Support\MediaVault;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Après chaque requête d'écriture (Livewire/Filament : enregistrement d'un
 * article, d'un projet, des réglages…), copie en base les fichiers uploadés
 * nouveaux ou modifiés — le disque de l'hébergeur gratuit est éphémère, la
 * base est le seul stockage durable (voir App\Support\MediaVault).
 *
 * Le travail se fait dans terminate(), donc APRÈS l'envoi de la réponse :
 * l'admin ne ressent aucune latence.
 */
class PersistUploadedMedia
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return;
        }

        try {
            MediaVault::persist();
        } catch (\Throwable $e) {
            // Jamais bloquant pour l'admin ; on trace pour diagnostic.
            Log::error('MediaVault persist : ' . $e->getMessage());
        }
    }
}
