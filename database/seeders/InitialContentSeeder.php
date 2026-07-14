<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Charge le contenu initial du portfolio (PortfolioSeeder) UNIQUEMENT si la
 * base est encore vide (premier déploiement).
 *
 * Pourquoi ce garde-fou : PortfolioSeeder fait des `updateOrCreate`, donc le
 * relancer à chaque redémarrage du conteneur écraserait les modifications que
 * tu fais depuis l'admin. En vérifiant d'abord qu'aucun projet n'existe, on
 * seed le contenu une seule fois, puis on n'y touche plus jamais.
 *
 * Utile sur Render (tier gratuit sans accès shell) où l'on ne peut pas lancer
 * le seed manuellement une fois pour toutes.
 */
class InitialContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::query()->exists()) {
            $this->command?->info('Contenu déjà présent — seed initial ignoré.');

            return;
        }

        $this->command?->info('Base vide — chargement du contenu initial (PortfolioSeeder).');
        $this->call(PortfolioSeeder::class);
    }
}
