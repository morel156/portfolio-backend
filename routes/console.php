<?php

use App\Support\MediaVault;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Réécrit sur disque les uploads sauvegardés en base (lancé au boot du
// conteneur — voir docker/entrypoint.sh — car le disque de Render est éphémère).
Artisan::command('media:restore', function () {
    $n = MediaVault::restore();
    $this->info("Médias restaurés depuis la base : {$n}");
})->purpose('Restaure les uploads (disque public) depuis la base');

// Copie en base les fichiers du disque public qui n'y sont pas encore
// (rattrapage manuel ; en temps normal le middleware PersistUploadedMedia
// le fait automatiquement après chaque écriture dans l'admin).
Artisan::command('media:persist', function () {
    $n = MediaVault::persist();
    $this->info("Médias sauvegardés en base : {$n}");
})->purpose('Sauvegarde les uploads (disque public) dans la base');
