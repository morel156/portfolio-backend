<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('category')->nullable()->after('impact');
            $table->integer('year')->nullable()->after('category');
            $table->json('stats')->nullable()->after('year'); // {risks:"87%", accuracy:"92%"}
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->json('technologies')->nullable()->after('description');
            $table->text('gain')->nullable()->after('technologies');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('author')->nullable()->after('category');
            $table->integer('views')->default(0)->after('reading_time');
            $table->boolean('featured')->default(false)->after('views');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->string('period')->nullable()->after('description');
            $table->json('tags')->nullable()->after('period');
        });

        Schema::table('formations', function (Blueprint $table) {
            $table->string('badge')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('projects', fn (Blueprint $t) => $t->dropColumn(['category', 'year', 'stats']));
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn(['slug', 'technologies', 'gain']));
        Schema::table('blog_posts', fn (Blueprint $t) => $t->dropColumn(['author', 'views', 'featured']));
        Schema::table('experiences', fn (Blueprint $t) => $t->dropColumn(['period', 'tags']));
        Schema::table('formations', fn (Blueprint $t) => $t->dropColumn(['badge']));
    }
};
