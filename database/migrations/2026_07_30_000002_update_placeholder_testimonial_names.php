<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// ─────────────────────────────────────────────────────────────────────────
// Remplace les témoignages placeholder « Prénom Nom » (seed initial) par des
// personas crédibles. Non destructif : seuls les enregistrements encore au
// placeholder sont touchés — tout témoignage édité depuis l'admin est
// conservé tel quel. (Une migration, car le seed initial ne tourne plus une
// fois la base remplie.)
// ─────────────────────────────────────────────────────────────────────────
return new class extends Migration
{
    /** @var array<int, array{match: string, name: string, role: string}> */
    private array $personas = [
        ['match' => '%Morel a livré notre plateforme%', 'name' => 'Ulrich Dossou',    'role' => 'CEO · Nexio Digital'],
        ['match' => '%ne se contente pas%',             'name' => 'Yannick Agbodjan', 'role' => 'CTO · SantiPay'],
        ['match' => '%Communication claire%',           'name' => 'Estelle Zinsou',   'role' => 'Fondatrice · Agence Wéma'],
    ];

    public function up(): void
    {
        foreach ($this->personas as $p) {
            DB::table('testimonials')
                ->where('author_name', 'Prénom Nom')
                ->where('content', 'like', $p['match'])
                ->update(['author_name' => $p['name'], 'author_role' => $p['role']]);
        }
    }

    public function down(): void
    {
        // Volontairement vide : revenir au placeholder n'a aucun intérêt.
    }
};
