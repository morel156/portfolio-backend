<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Derrière le proxy HTTPS de Railway : on fait confiance au proxy pour
        // que Laravel détecte le HTTPS et génère des URLs https:// (assets
        // Filament, liens /storage, liens dans les emails) → évite le contenu
        // mixte. En local (pas de proxy) ceci est sans effet.
        $middleware->trustProxies(at: '*');

        $middleware->api(prepend: [
            // Handle CORS
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);

        // Copie en base les uploads de l'admin après chaque écriture :
        // le disque de Render est éphémère, la base Neon est durable.
        $middleware->web(append: [
            \App\Http\Middleware\PersistUploadedMedia::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
