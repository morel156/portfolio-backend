<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Sème UNIQUEMENT le groupe `home` (titres de sections + listes de l'accueil),
 * de façon idempotente et non destructive : n'écrase jamais une valeur déjà
 * saisie par l'admin, et ne touche à aucun autre contenu.
 *
 *   php artisan db:seed --class=Database\\Seeders\\HomeSectionsSeeder
 */
class HomeSectionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->textDefaults() as $key => $value) {
            $this->setIfMissing('home', $key, $value, 'text');
        }

        $this->setIfMissing('home', 'process_steps', $this->processSteps(), 'json');
        $this->setIfMissing('home', 'faqs', $this->faqs(), 'json');
    }

    /** N'écrit que si la clé n'existe pas encore (préserve les éditions admin). */
    protected function setIfMissing(string $group, string $key, $value, string $type): void
    {
        $exists = Setting::where('group', $group)->where('key', $key)->exists();
        if (! $exists) {
            Setting::set($group, $key, $value, $type);
        }
    }

    /** @return array<string,string> */
    protected function textDefaults(): array
    {
        return [
            'services_eyebrow'  => 'Capabilities',
            'services_headline' => "Je construis des systèmes web\npensés pour durer",
            'services_subtitle' => "Du développement full stack à l'architecture de systèmes complexes, chaque solution est conçue avec une logique produit et une vision long terme.",

            'projects_eyebrow'  => 'Projets en Vedette',
            'projects_headline' => "Chaque projet,\nune startup réelle.",
            'projects_subtitle' => "Chaque projet est conçu comme un vrai produit avec une logique, une expérience, une architecture et une vision claire.",

            'process_eyebrow'  => 'Mon Processus',
            'process_headline' => "Un bon produit ne se \nconstruit jamais au hasard.",
            'process_subtitle' => "Derrière chaque interface fluide, il y a des dizaines de décisions invisibles.",

            'stack_eyebrow'  => 'Stack & Technologies',
            'stack_headline' => 'Des technologies modernes',
            'stack_accent'   => "au service d'expériences solides.",

            'expertise_eyebrow'  => 'Expertise élargie',
            'expertise_headline' => 'Au-delà du code classique,',
            'expertise_accent'   => 'trois superpowers.',
            'expertise_subtitle' => "Des compétences complémentaires qui permettent d'adresser différents types de projets.",

            'roadmap_eyebrow'  => 'Vision & Roadmap',
            'roadmap_headline' => "Je ne veux pas seulement suivre l'évolution du web.",
            'roadmap_accent'   => 'Je veux construire avec elle.',

            'testimonials_eyebrow'  => 'Témoignages',
            'testimonials_headline' => "Ils m'ont confié",
            'testimonials_accent'   => 'leurs projets.',
            'testimonials_subtitle' => "Ce que disent les personnes avec qui j'ai collaboré.",

            'faq_eyebrow'  => 'FAQ',
            'faq_headline' => "Questions Fréquemment\nPosées",

            'contactform_title' => 'Avez-Vous Une Question ?',

            'final_headline' => "Vous avez une idée,\nun système ou un produit",
            'final_accent'   => 'à construire ?',

            'blog_eyebrow'  => 'Articles',
            'blog_headline' => 'Mon Blog Récent',
        ];
    }

    /** @return array<int,array<string,string>> */
    protected function processSteps(): array
    {
        return [
            ['num' => '01', 'title' => 'Comprendre avant de construire', 'desc' => "Objectifs, utilisateurs, problèmes. Je plonge dans votre contexte avant d'écrire une seule ligne."],
            ['num' => '02', 'title' => 'Transformer une idée en système cohérent', 'desc' => 'Architecture, expérience, direction visuelle. Chaque décision est justifiée.'],
            ['num' => '03', 'title' => 'Développer avec précision et logique', 'desc' => 'Performance, maintenabilité, qualité. Du code propre qui évolue dans le temps.'],
            ['num' => '04', 'title' => 'Créer quelque chose capable d\'évoluer', 'desc' => 'Optimisation, données, scalabilité. Votre produit grandit avec vos ambitions.'],
        ];
    }

    /** @return array<int,array<string,string>> */
    protected function faqs(): array
    {
        return [
            ['q' => 'Quelles technologies maîtrisez-vous ?', 'a' => 'Laravel, React, Next.js, TypeScript, Python, SQL — et je monte en compétences sur AWS et Docker.'],
            ['q' => 'Êtes-vous disponible en freelance ?', 'a' => 'Oui, disponible pour missions freelance court/moyen terme. Contactez-moi pour discuter de votre projet.'],
            ['q' => 'Quel est votre processus de travail ?', 'a' => 'Brief → Architecture → Développement agile → Tests → Livraison → Suivi post-livraison.'],
            ['q' => 'Proposez-vous de la maintenance ?', 'a' => 'Oui, forfaits mensuels : mises à jour, corrections de bugs et petites évolutions inclus.'],
        ];
    }
}
