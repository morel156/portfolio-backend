<?php

namespace App\Support;

use App\Models\MediaBlob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Sauvegarde/restauration des fichiers du disque "public" dans la base.
 *
 * Pourquoi : sur l'hébergement gratuit (Render), le disque est éphémère —
 * chaque redéploiement ou réveil du conteneur efface les uploads de l'admin
 * (images d'articles, de projets, CV…). La base Neon est le seul stockage
 * durable → on y copie chaque fichier uploadé, et on les réécrit sur disque
 * au démarrage du conteneur.
 *
 * Branchements :
 *  - middleware PersistUploadedMedia  → persist() après chaque écriture admin ;
 *  - commande `php artisan media:restore` → restore() au boot (entrypoint) ;
 *  - route /storage/{path}            → sert depuis la base si absent du disque.
 */
class MediaVault
{
    /**
     * Taille max persistée en base (25 Mo). Au-delà (grosses vidéos), le
     * fichier n'est pas copié : préférer un lien YouTube/Vimeo (champ
     * "Vidéo (lien)" de l'admin), sinon il disparaîtra au prochain
     * redéploiement de l'hébergeur.
     */
    public const MAX_BYTES = 25 * 1024 * 1024;

    /** Copie en base les fichiers du disque public nouveaux ou modifiés. */
    public static function persist(): int
    {
        $disk = Storage::disk('public');
        $known = MediaBlob::query()->pluck('size', 'path'); // path => size
        $saved = 0;

        foreach ($disk->allFiles() as $path) {
            if (str_starts_with(basename($path), '.')) {
                continue; // .gitignore et fichiers cachés
            }

            $size = (int) $disk->size($path);
            if ($size > self::MAX_BYTES) {
                Log::warning("MediaVault : {$path} non persisté (" . round($size / 1048576) . ' Mo > 25 Mo) — il sera perdu au prochain redéploiement.');
                continue;
            }
            if (isset($known[$path]) && (int) $known[$path] === $size) {
                continue; // déjà en base, inchangé
            }

            $content = $disk->get($path);
            if ($content === null) {
                continue;
            }

            MediaBlob::updateOrCreate(
                ['path' => $path],
                ['content' => base64_encode($content), 'size' => $size],
            );
            $saved++;
        }

        return $saved;
    }

    /** Réécrit sur disque les fichiers présents en base mais absents du disque. */
    public static function restore(): int
    {
        $disk = Storage::disk('public');
        $restored = 0;

        // On liste d'abord sans le contenu (léger), puis on charge blob par blob.
        MediaBlob::query()->select(['id', 'path'])->orderBy('id')
            ->chunkById(50, function ($blobs) use ($disk, &$restored) {
                foreach ($blobs as $blob) {
                    if ($disk->exists($blob->path)) {
                        continue;
                    }
                    $full = MediaBlob::query()->find($blob->id);
                    if (! $full) {
                        continue;
                    }
                    $disk->put($blob->path, base64_decode($full->content));
                    $restored++;
                }
            });

        return $restored;
    }

    /** Type MIME déduit de l'extension (suffisant pour nos uploads admin). */
    public static function mimeFor(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'avif' => 'image/avif',
            'ico' => 'image/x-icon',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'mov' => 'video/quicktime',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
