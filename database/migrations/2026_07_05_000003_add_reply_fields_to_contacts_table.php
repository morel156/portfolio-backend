<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('ip', 45)->nullable()->after('message');
            $table->timestamp('read_at')->nullable()->after('status');
            $table->longText('reply_body')->nullable()->after('read_at');
            $table->timestamp('replied_at')->nullable()->after('reply_body');
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['phone', 'ip', 'read_at', 'reply_body', 'replied_at']);
        });
    }
};
