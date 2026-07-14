<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Sème les titres de sections (hero + en-têtes) des pages Services / Projets /
 * Blog / Contact, dans des groupes dédiés (sv, pj, bl, ct). Idempotent et non
 * destructif : n'écrase jamais une valeur déjà saisie par l'admin.
 *
 *   php artisan db:seed --class=Database\\Seeders\\PageSectionsSeeder
 */
class PageSectionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->defaults() as $group => $pairs) {
            foreach ($pairs as $key => $value) {
                $this->setIfMissing($group, $key, $value);
            }
        }
    }

    protected function setIfMissing(string $group, string $key, string $value): void
    {
        if (! Setting::where('group', $group)->where('key', $key)->exists()) {
            Setting::set($group, $key, $value, 'text');
        }
    }

    /** @return array<string,array<string,string>> */
    protected function defaults(): array
    {
        return [
            // ── Page Services (sv) ──
            'sv' => [
                'hero_title'    => 'Je construis des produits web',
                'hero_accent'   => 'qui créent un impact réel.',
                'hero_subtitle' => 'Je construis des produits qui donnent une vraie sensation de qualité, des systèmes pensés avec soin, architecturés pour durer et conçus pour créer des expériences dont les utilisateurs se souviennent.',

                'bring_eyebrow'  => "Ce que j'apporte",
                'bring_title'    => "Bien plus qu'un développeur,",
                'bring_accent'   => 'une vision complète du produit.',
                'bring_subtitle' => "Chaque mission que j'accepte est abordée avec la même exigence : comprendre le contexte, maîtriser la technique, et créer quelque chose qui crée de la valeur réelle.",

                'services_eyebrow'  => 'Services',
                'services_title'    => 'Des services pensés pour',
                'services_accent'   => "des projets qui ont de l'ambition.",
                'services_subtitle' => 'Chaque prestation est conçue pour créer un impact mesurable, pas juste livrer quelque chose qui "fonctionne", mais quelque chose dont vous serez fier.',

                'process_eyebrow'  => 'Processus de travail',
                'process_title'    => 'Un bon produit ne se construit',
                'process_accent'   => 'jamais au hasard.',
                'process_subtitle' => 'Derrière chaque livraison fluide, il y a un processus rigoureux, une communication claire et une attention portée à chaque étape.',

                'why_eyebrow'  => 'Pourquoi moi ?',
                'why_title'    => 'Ce qui me différencie',
                'why_accent'   => "n'est pas que technique.",
                'why_subtitle' => "Les bons développeurs sont nombreux. Ceux qui comprennent le produit, les utilisateurs, la vision business ET la technique, c'est plus rare.",

                'stack_eyebrow' => 'Stack & Outils',
                'stack_title'   => 'Les technologies que je maîtrise',
                'stack_accent'  => 'au service de vos projets.',

                'collab_eyebrow'  => 'Collaboration',
                'collab_title'    => 'Je travaille avec des équipes',
                'collab_accent'   => 'qui ont des projets qui comptent.',
                'collab_subtitle' => "Peu importe le contexte, startup, entreprise, solopreneur, je m'adapte à votre rythme, votre culture et vos exigences.",
            ],

            // ── Page Projets (pj) ──
            'pj' => [
                'hero_title'    => 'Chaque projet est une startup réelle.',
                'hero_subtitle' => "Pas de templates, pas de lorem ipsum. Voici les produits que j'ai construits pour transformer des idées ambitieuses en réalités palpables.",
                'filter_eyebrow' => 'Filtrer par technologie',
                'filter_title'   => 'Explorez par stack',
                'cta_title'      => 'Vous avez un projet semblable ?',
                'cta_subtitle'   => 'Je suis disponible pour transformer vos idées en produits exceptionnels. Discutons de votre vision.',
            ],

            // ── Page Blog (bl) ──
            'bl' => [
                'hero_title'      => 'Partage de connaissances & insights.',
                'hero_subtitle'   => "Articles, tutoriels et réflexions sur le développement full stack, l'architecture web et l'évolution vers le Data Engineering.",
                'featured_eyebrow' => 'Populaire cette semaine',
                'featured_title'   => 'Articles en vedette',
            ],

            // ── Page Contact — hero (réutilise le groupe "contact" déjà éditable) ──
            'contact' => [
                'heroTitle'    => 'Parlons de votre idée.',
                'heroSubtitle' => "Je suis disponible pour discuter de vos projets ambitieux, vos défis techniques ou simplement explorer comment nous pouvons créer quelque chose d'exceptionnel ensemble.",
            ],

            // ── Page Contact — sections (ct) ──
            'ct' => [
                'join_eyebrow'  => 'Comment me joindre',
                'join_title'    => 'Plusieurs façons de',
                'join_accent'   => 'démarrer la conversation.',
                'join_subtitle' => 'Choisissez la méthode qui vous convient. Je réponds rapidement et je suis là pour vous écouter.',

                'form_eyebrow'  => 'Formulaire de contact',
                'form_title'    => 'Parlez-moi de votre',
                'form_accent'   => 'projet en détail.',
                'form_subtitle' => 'Plus vous me donnez de détails, mieux je pourrai comprendre votre vision et vous proposer une approche adaptée.',

                'why_eyebrow'  => 'Pourquoi me contacter',
                'why_title'    => 'Je ne suis pas un simple',
                'why_accent'   => 'prestataire technique.',
                'why_subtitle' => 'Voici ce qui se passe quand vous travaillez avec moi:',

                'faq_eyebrow' => 'Questions fréquentes',
                'faq_title'   => 'Vos questions sur',
                'faq_accent'  => "comment j'opère.",
            ],
        ];
    }
}
