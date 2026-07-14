<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Crée (ou met à jour) le compte administrateur Filament à partir des
 * variables d'environnement ADMIN_EMAIL / ADMIN_PASSWORD (+ ADMIN_NAME).
 *
 * • Idempotent : `updateOrCreate` sur l'email → ré-exécutable à chaque
 *   déploiement sans créer de doublon. Si ADMIN_PASSWORD change, le mot de
 *   passe est mis à jour (pratique pour ne jamais être bloqué dehors).
 * • Sûr : ne fait rien si les identifiants ne sont pas fournis (évite un
 *   compte fantôme avec un mot de passe vide).
 *
 * Le mot de passe est passé en clair : le model User caste `password` en
 * `hashed`, donc Laravel le hashe automatiquement à l'enregistrement.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (blank($email) || blank($password)) {
            $this->command?->warn('AdminUserSeeder ignoré : ADMIN_EMAIL / ADMIN_PASSWORD non définis.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Admin'),
                'password' => $password,
            ],
        );

        $this->command?->info("Compte admin prêt : {$email}");
    }
}
