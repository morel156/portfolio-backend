<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->json('images')->nullable()->after('featured_image');       // galerie de photos
            $table->string('video')->nullable()->after('images');              // fichier vidéo uploadé
            $table->string('video_url')->nullable()->after('video');           // lien YouTube / Vimeo
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['images', 'video', 'video_url']);
        });
    }
};
