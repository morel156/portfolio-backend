<?php

use App\Http\Controllers\NewsletterController;
use App\Models\MediaBlob;
use App\Support\MediaVault;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

// One-click newsletter unsubscribe (link embedded in each email).
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');

// ─────────────────────────────────────────────────────────────────────────
// Secours médias : si un fichier uploadé manque sur le disque (disque
// éphémère de l'hébergeur, effacé à chaque redéploiement), on le sert depuis
// la base et on le remet sur disque au passage. Quand le fichier existe,
// le serveur web le sert directement via public/storage et cette route
// n'est jamais atteinte.
// ─────────────────────────────────────────────────────────────────────────
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);

    $disk = Storage::disk('public');
    if ($disk->exists($path)) {
        return response()->file($disk->path($path));
    }

    $blob = MediaBlob::query()->where('path', $path)->first();
    abort_unless($blob, 404);

    $content = base64_decode($blob->content);

    // Ré-hydrate le disque pour que les prochains hits soient servis en direct.
    try {
        $disk->put($path, $content);
    } catch (\Throwable) {
        // Non bloquant : on sert quand même depuis la base.
    }

    return response($content, 200, [
        'Content-Type' => MediaVault::mimeFor($path),
        // Noms de fichiers ULID uniques par upload → cache long sans risque.
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('path', '.+');
