<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ─────────────────────────────────────────────────────────────────────────
// Coffre-fort des médias uploadés (images/vidéos de l'admin).
// L'hébergement gratuit (Render) a un disque ÉPHÉMÈRE : chaque redéploiement
// ou réveil du conteneur repart d'un disque vierge et perd les uploads.
// La base (Neon), elle, survit → on y garde une copie de chaque fichier,
// restaurée sur disque au démarrage (voir docker/entrypoint.sh) et servie
// en secours par la route /storage/{path} (voir routes/web.php).
// ─────────────────────────────────────────────────────────────────────────
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_blobs', function (Blueprint $table) {
            $table->id();
            $table->string('path', 500)->unique();          // chemin relatif au disque "public" (ex. blog/xxx.jpg)
            $table->unsignedBigInteger('size')->default(0); // taille du fichier d'origine, en octets
            $table->longText('content');                    // contenu encodé en base64 (portable MySQL/Postgres)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_blobs');
    }
};
