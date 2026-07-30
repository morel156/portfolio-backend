<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use UnitEnum;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.manage-site-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static ?string $navigationLabel = 'Réglages du site';

    protected static ?string $title = 'Réglages du site';

    protected static string|UnitEnum|null $navigationGroup = 'Contenu du site';

    protected static ?int $navigationSort = 0;

    /** @var array<string, mixed> */
    public ?array $data = [];

    /**
     * Cette page pilote tout le contenu du site : le formulaire est volumineux
     * (plusieurs centaines de champs + repeaters). On laisse un peu plus de
     * marge mémoire que le défaut PHP (128 Mo), uniquement pour cette page, à
     * chaque requête Livewire (affichage ET enregistrement).
     */
    public function boot(): void
    {
        if ((int) ini_get('memory_limit') > 0 && (int) ini_get('memory_limit') < 512) {
            ini_set('memory_limit', '512M');
        }
    }

    /**
     * Scalar text fields: [group, key].
     */
    protected function textFields(): array
    {
        return [
            ['navbar', 'brand'], ['navbar', 'logoInitials'], ['navbar', 'phone'], ['navbar', 'phoneHref'],
            ['hero', 'headlineLine1'], ['hero', 'headlineLine2'], ['hero', 'headlineAccent'], ['hero', 'subtitle'],
            ['contact', 'email'], ['contact', 'phone'], ['contact', 'phoneHref'], ['contact', 'address'],
            ['contact', 'heroTitle'], ['contact', 'heroSubtitle'],
            ['social', 'github'], ['social', 'linkedin'], ['social', 'twitter'],
            ['footer', 'brand'], ['footer', 'tagline'], ['footer', 'copyright'], ['footer', 'builtWith'],
            ['footer', 'newsletterTitle'], ['footer', 'newsletterDesc'], ['footer', 'newsletterPlaceholder'],
            ['about', 'eyebrow'], ['about', 'headline'], ['about', 'body'],
            ['about', 'heroTitle1'], ['about', 'heroTitle2'], ['about', 'heroTitle3'],
            ['about', 'heroSubtitle'], ['about', 'heroQuote'], ['about', 'storyHeadline'],
            ['about', 'location'], ['about', 'cvHref'], ['about', 'cvFile'], ['about', 'role'],
            ['about', 'storyHighlightQuote'], ['about', 'storyHighlightAuthor'],
            ['about', 'philosophyHeadline'], ['about', 'philosophySubtitle'],
            ['about', 'dataHeadline'], ['about', 'personalityHeadline'],
            ['seo', 'title'], ['seo', 'description'],
            // Titres des sections de l'accueil (groupe "home")
            ['home', 'services_eyebrow'], ['home', 'services_headline'], ['home', 'services_subtitle'],
            ['home', 'projects_eyebrow'], ['home', 'projects_headline'], ['home', 'projects_subtitle'],
            ['home', 'process_eyebrow'], ['home', 'process_headline'], ['home', 'process_subtitle'],
            ['home', 'stack_eyebrow'], ['home', 'stack_headline'], ['home', 'stack_accent'],
            ['home', 'expertise_eyebrow'], ['home', 'expertise_headline'], ['home', 'expertise_accent'], ['home', 'expertise_subtitle'],
            ['home', 'roadmap_eyebrow'], ['home', 'roadmap_headline'], ['home', 'roadmap_accent'],
            ['home', 'testimonials_eyebrow'], ['home', 'testimonials_headline'], ['home', 'testimonials_accent'], ['home', 'testimonials_subtitle'],
            ['home', 'faq_eyebrow'], ['home', 'faq_headline'],
            ['home', 'contactform_title'],
            ['home', 'final_headline'], ['home', 'final_accent'],
            ['home', 'blog_eyebrow'], ['home', 'blog_headline'],
            // Page Services (groupe "sv")
            ['sv', 'hero_title'], ['sv', 'hero_accent'], ['sv', 'hero_subtitle'],
            ['sv', 'bring_eyebrow'], ['sv', 'bring_title'], ['sv', 'bring_accent'], ['sv', 'bring_subtitle'],
            ['sv', 'services_eyebrow'], ['sv', 'services_title'], ['sv', 'services_accent'], ['sv', 'services_subtitle'],
            ['sv', 'process_eyebrow'], ['sv', 'process_title'], ['sv', 'process_accent'], ['sv', 'process_subtitle'],
            ['sv', 'why_eyebrow'], ['sv', 'why_title'], ['sv', 'why_accent'], ['sv', 'why_subtitle'],
            ['sv', 'stack_eyebrow'], ['sv', 'stack_title'], ['sv', 'stack_accent'],
            ['sv', 'collab_eyebrow'], ['sv', 'collab_title'], ['sv', 'collab_accent'], ['sv', 'collab_subtitle'],
            // Page Projets (groupe "pj")
            ['pj', 'hero_title'], ['pj', 'hero_subtitle'],
            ['pj', 'filter_eyebrow'], ['pj', 'filter_title'],
            ['pj', 'cta_title'], ['pj', 'cta_subtitle'],
            // Page Blog (groupe "bl")
            ['bl', 'hero_title'], ['bl', 'hero_subtitle'],
            ['bl', 'featured_eyebrow'], ['bl', 'featured_title'],
            // Page Contact — sections (groupe "ct")
            ['ct', 'join_eyebrow'], ['ct', 'join_title'], ['ct', 'join_accent'], ['ct', 'join_subtitle'],
            ['ct', 'form_eyebrow'], ['ct', 'form_title'], ['ct', 'form_accent'], ['ct', 'form_subtitle'],
            ['ct', 'why_eyebrow'], ['ct', 'why_title'], ['ct', 'why_accent'], ['ct', 'why_subtitle'],
            ['ct', 'faq_eyebrow'], ['ct', 'faq_title'], ['ct', 'faq_accent'],
        ];
    }

    /**
     * Array fields edited through repeaters: [group, key].
     */
    protected function jsonFields(): array
    {
        return [
            ['navbar', 'links'],
            ['footer', 'links'],
            ['footer', 'services'],
            ['home', 'process_steps'],
            ['home', 'faqs'],
            ['about', 'storyParagraphs'],
            ['about', 'dataBody'],
            ['about', 'timeline'],
            ['about', 'stats'],
            ['about', 'dataRoadmap'],
            ['about', 'philosophyPoints'],
            ['about', 'personalityCards'],
            ['about', 'watchItems'],
        ];
    }

    public function mount(): void
    {
        $state = [];

        foreach ($this->textFields() as [$group, $key]) {
            $value = Setting::get($group, $key);
            data_set($state, "$group.$key", is_array($value) ? '' : $value);
        }

        foreach ($this->jsonFields() as [$group, $key]) {
            $value = Setting::get($group, $key);
            data_set($state, "$group.$key", is_array($value) ? $value : []);
        }

        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identité & navigation')
                    ->description('Marque, logo, téléphone et liens de la barre de navigation (toutes les pages).')
                    ->columns(2)
                    ->schema([
                        TextInput::make('navbar.brand')->label('Nom / Marque'),
                        TextInput::make('navbar.logoInitials')->label('Initiales du logo'),
                        TextInput::make('navbar.phone')->label('Téléphone affiché'),
                        TextInput::make('navbar.phoneHref')->label('Lien téléphone (tel:)'),
                        Repeater::make('navbar.links')
                            ->label('Liens du menu')
                            ->columnSpanFull()
                            ->columns(2)
                            ->schema([
                                TextInput::make('label')->label('Texte'),
                                TextInput::make('href')->label('Lien'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ]),

                Section::make('Titre principal (Hero — accueil)')
                    ->description('Le grand titre H1 de la page d\'accueil, en trois parties.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('hero.headlineLine1')->label('Ligne 1'),
                        TextInput::make('hero.headlineLine2')->label('Ligne 2'),
                        TextInput::make('hero.headlineAccent')->label('Accent (coloré)'),
                        Textarea::make('hero.subtitle')->label('Sous-titre')->rows(3)->columnSpanFull(),
                    ]),

                Section::make('Coordonnées')
                    ->description('Affichées sur la page Contact et dans le pied de page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact.email')->label('Email de contact')->email(),
                        TextInput::make('contact.phone')->label('Téléphone'),
                        TextInput::make('contact.phoneHref')->label('Lien téléphone (tel:)'),
                        TextInput::make('contact.address')->label('Adresse'),
                        TextInput::make('contact.heroTitle')->label('Titre page Contact')->columnSpanFull(),
                        Textarea::make('contact.heroSubtitle')->label('Sous-titre page Contact')->rows(2)->columnSpanFull(),
                    ]),

                Section::make('Réseaux sociaux')
                    ->description('Liens appliqués automatiquement dans les pieds de page de toutes les pages.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('social.github')->label('GitHub')->url(),
                        TextInput::make('social.linkedin')->label('LinkedIn')->url(),
                        TextInput::make('social.twitter')->label('Twitter / X')->url(),
                    ]),

                Section::make('Pied de page')
                    ->description('Contenu commun à toutes les pages.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('footer.brand')->label('Marque (footer)'),
                        TextInput::make('footer.copyright')->label('Copyright')->helperText('Utilisez {year} pour l\'année en cours.'),
                        Textarea::make('footer.tagline')->label('Slogan')->rows(2)->columnSpanFull(),
                        TextInput::make('footer.builtWith')->label('Ligne « Conçu avec »')->columnSpanFull(),
                        TextInput::make('footer.newsletterTitle')->label('Newsletter — titre'),
                        TextInput::make('footer.newsletterPlaceholder')->label('Newsletter — placeholder'),
                        Textarea::make('footer.newsletterDesc')->label('Newsletter — description')->rows(2)->columnSpanFull(),
                        Repeater::make('footer.links')
                            ->label('Liens utiles')
                            ->columns(2)
                            ->schema([
                                TextInput::make('label')->label('Texte'),
                                TextInput::make('href')->label('Lien'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                        Repeater::make('footer.services')
                            ->label('Liens « Ce que je fais »')
                            ->columns(2)
                            ->schema([
                                TextInput::make('label')->label('Texte'),
                                TextInput::make('href')->label('Lien'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ]),

                Section::make('Page « À propos » — textes principaux')
                    ->description('Les textes courts. Les listes détaillées (timeline, philosophie…) restent dans « Réglages avancés ».')
                    ->columns(2)
                    ->schema([
                        TextInput::make('about.eyebrow')->label('Sur-titre'),
                        TextInput::make('about.headline')->label('Titre')->columnSpanFull(),
                        Textarea::make('about.body')->label('Paragraphe d\'intro')->rows(4)->columnSpanFull(),
                        TextInput::make('about.heroTitle1')->label('Hero — ligne 1'),
                        TextInput::make('about.heroTitle2')->label('Hero — ligne 2'),
                        TextInput::make('about.heroTitle3')->label('Hero — ligne 3'),
                        Textarea::make('about.heroSubtitle')->label('Hero — sous-titre')->rows(2)->columnSpanFull(),
                        Textarea::make('about.heroQuote')->label('Citation hero')->rows(2)->columnSpanFull(),
                        TextInput::make('about.storyHeadline')->label('Titre section « Histoire »')->columnSpanFull(),
                    ]),

                Section::make('À propos — Hero & Histoire (détails)')
                    ->description('Page « À propos » : localisation, CV, rôle, citation et paragraphes de l\'histoire.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('about.location')->label('Localisation'),
                        TextInput::make('about.role')->label('Rôle affiché'),
                        FileUpload::make('about.cvFile')
                            ->label('CV — fichier PDF (upload)')
                            ->helperText('Téléverse ton CV ici. Il sera servi directement par le bouton « Télécharger CV ».')
                            ->disk('public')
                            ->directory('cv')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),
                        TextInput::make('about.cvHref')
                            ->label('CV — lien externe (optionnel)')
                            ->helperText('Alternative : colle un lien (Google Drive, Dropbox…). Utilisé seulement si aucun fichier n\'est téléversé ci-dessus.')
                            ->columnSpanFull(),
                        TextInput::make('about.storyHighlightAuthor')->label('Citation — auteur'),
                        Textarea::make('about.storyHighlightQuote')->label('Citation mise en avant')->rows(2)->columnSpanFull(),
                        Repeater::make('about.storyParagraphs')
                            ->label('Paragraphes de l\'histoire')
                            ->columnSpanFull()
                            ->schema([
                                Textarea::make('text')->label('Paragraphe')->rows(3),
                            ])
                            ->reorderable()
                            ->collapsible(),
                    ]),

                Section::make('À propos — Philosophie')
                    ->collapsed()
                    ->schema([
                        TextInput::make('about.philosophyHeadline')->label('Titre')->columnSpanFull(),
                        Textarea::make('about.philosophySubtitle')->label('Sous-titre')->rows(2)->columnSpanFull(),
                        Repeater::make('about.philosophyPoints')
                            ->label('Points')
                            ->schema([
                                TextInput::make('title')->label('Titre'),
                                Textarea::make('desc')->label('Description')->rows(2),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ]),

                Section::make('À propos — Pourquoi la Data')
                    ->collapsed()
                    ->schema([
                        TextInput::make('about.dataHeadline')->label('Titre')->columnSpanFull(),
                        Repeater::make('about.dataBody')
                            ->label('Paragraphes')
                            ->schema([
                                Textarea::make('text')->label('Paragraphe')->rows(3),
                            ])
                            ->reorderable()
                            ->collapsible(),
                        Repeater::make('about.dataRoadmap')
                            ->label('Feuille de route')
                            ->columns(2)
                            ->schema([
                                TextInput::make('label')->label('Étape'),
                                Toggle::make('done')->label('Terminé'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ]),

                Section::make('À propos — Personnalité & Veille')
                    ->collapsed()
                    ->schema([
                        TextInput::make('about.personalityHeadline')->label('Titre « En dehors du code »')->columnSpanFull(),
                        Repeater::make('about.personalityCards')
                            ->label('Cartes personnalité')
                            ->schema([
                                TextInput::make('title')->label('Titre'),
                                Textarea::make('desc')->label('Description')->rows(2),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                        Repeater::make('about.watchItems')
                            ->label('Veille & ressources')
                            ->columns(2)
                            ->schema([
                                TextInput::make('label')->label('Catégorie'),
                                TextInput::make('val')->label('Détail'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null),
                    ]),

                Section::make('À propos — Timeline & Statistiques')
                    ->collapsed()
                    ->schema([
                        Repeater::make('about.timeline')
                            ->label('Timeline « En bref »')
                            ->columns(2)
                            ->schema([
                                TextInput::make('year')->label('Année'),
                                TextInput::make('event')->label('Événement')->columnSpanFull(),
                                Toggle::make('done')->label('Atteint'),
                                Toggle::make('current')->label('En cours'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['year'] ?? null),
                        Repeater::make('about.stats')
                            ->label('Statistiques')
                            ->columns(3)
                            ->schema([
                                TextInput::make('n')->label('Nombre'),
                                TextInput::make('s')->label('Suffixe'),
                                TextInput::make('l')->label('Libellé'),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => ($state['n'] ?? '') . ($state['s'] ?? '')),
                    ]),

                Section::make('Accueil — Titres des sections')
                    ->description('Sur-titres, titres et sous-titres de chaque section de la page d\'accueil. Utilisez un retour à la ligne dans les titres marqués « (multi-ligne) » pour couper sur deux lignes.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('home.services_eyebrow')->label('Services — sur-titre'),
                        Textarea::make('home.services_headline')->label('Services — titre (multi-ligne)')->rows(2),
                        Textarea::make('home.services_subtitle')->label('Services — sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('home.projects_eyebrow')->label('Projets — sur-titre'),
                        Textarea::make('home.projects_headline')->label('Projets — titre (multi-ligne)')->rows(2),
                        Textarea::make('home.projects_subtitle')->label('Projets — sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('home.process_eyebrow')->label('Processus — sur-titre'),
                        Textarea::make('home.process_headline')->label('Processus — titre (multi-ligne)')->rows(2),
                        Textarea::make('home.process_subtitle')->label('Processus — sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('home.stack_eyebrow')->label('Stack — sur-titre'),
                        TextInput::make('home.stack_headline')->label('Stack — titre'),
                        TextInput::make('home.stack_accent')->label('Stack — accent (coloré)'),

                        TextInput::make('home.expertise_eyebrow')->label('Expertise — sur-titre'),
                        TextInput::make('home.expertise_headline')->label('Expertise — titre'),
                        TextInput::make('home.expertise_accent')->label('Expertise — accent (coloré)'),
                        Textarea::make('home.expertise_subtitle')->label('Expertise — sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('home.roadmap_eyebrow')->label('Roadmap — sur-titre'),
                        TextInput::make('home.roadmap_headline')->label('Roadmap — titre'),
                        TextInput::make('home.roadmap_accent')->label('Roadmap — accent (coloré)'),

                        TextInput::make('home.testimonials_eyebrow')->label('Témoignages — sur-titre'),
                        TextInput::make('home.testimonials_headline')->label('Témoignages — titre'),
                        TextInput::make('home.testimonials_accent')->label('Témoignages — accent (coloré)'),
                        Textarea::make('home.testimonials_subtitle')->label('Témoignages — sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('home.faq_eyebrow')->label('FAQ — sur-titre'),
                        Textarea::make('home.faq_headline')->label('FAQ — titre (multi-ligne)')->rows(2),

                        TextInput::make('home.contactform_title')->label('Titre du formulaire de contact')->columnSpanFull(),

                        Textarea::make('home.final_headline')->label('Section finale — titre (multi-ligne)')->rows(2),
                        TextInput::make('home.final_accent')->label('Section finale — accent (coloré)'),

                        TextInput::make('home.blog_eyebrow')->label('Blog — sur-titre'),
                        TextInput::make('home.blog_headline')->label('Blog — titre'),
                    ]),

                Section::make('Accueil — Étapes du Processus')
                    ->description('La liste des étapes affichées dans la section « Mon Processus ».')
                    ->collapsed()
                    ->schema([
                        Repeater::make('home.process_steps')
                            ->label('Étapes')
                            ->columns(2)
                            ->schema([
                                TextInput::make('num')->label('Numéro'),
                                TextInput::make('title')->label('Titre'),
                                Textarea::make('desc')->label('Description')->rows(2)->columnSpanFull(),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                    ]),

                Section::make('Accueil — FAQ')
                    ->description('Les questions / réponses de la section FAQ.')
                    ->collapsed()
                    ->schema([
                        Repeater::make('home.faqs')
                            ->label('Questions / Réponses')
                            ->schema([
                                TextInput::make('q')->label('Question'),
                                Textarea::make('a')->label('Réponse')->rows(2),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['q'] ?? null),
                    ]),

                Section::make('Page Services — titres des sections')
                    ->description('Hero et en-têtes de chaque section de la page Services. Le « titre » et l\'« accent » forment une phrase en deux morceaux (l\'accent est coloré).')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('sv.hero_title')->label('Hero — titre'),
                        TextInput::make('sv.hero_accent')->label('Hero — accent (coloré)'),
                        Textarea::make('sv.hero_subtitle')->label('Hero — sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('sv.bring_eyebrow')->label('« Ce que j\'apporte » — sur-titre'),
                        TextInput::make('sv.bring_title')->label('— titre'),
                        TextInput::make('sv.bring_accent')->label('— accent'),
                        Textarea::make('sv.bring_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('sv.services_eyebrow')->label('« Services » — sur-titre'),
                        TextInput::make('sv.services_title')->label('— titre'),
                        TextInput::make('sv.services_accent')->label('— accent'),
                        Textarea::make('sv.services_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('sv.process_eyebrow')->label('« Processus » — sur-titre'),
                        TextInput::make('sv.process_title')->label('— titre'),
                        TextInput::make('sv.process_accent')->label('— accent'),
                        Textarea::make('sv.process_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('sv.why_eyebrow')->label('« Pourquoi moi ? » — sur-titre'),
                        TextInput::make('sv.why_title')->label('— titre'),
                        TextInput::make('sv.why_accent')->label('— accent'),
                        Textarea::make('sv.why_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('sv.stack_eyebrow')->label('« Stack » — sur-titre'),
                        TextInput::make('sv.stack_title')->label('— titre'),
                        TextInput::make('sv.stack_accent')->label('— accent'),

                        TextInput::make('sv.collab_eyebrow')->label('« Collaboration » — sur-titre'),
                        TextInput::make('sv.collab_title')->label('— titre'),
                        TextInput::make('sv.collab_accent')->label('— accent'),
                        Textarea::make('sv.collab_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),
                    ]),

                Section::make('Page Projets — titres')
                    ->description('Hero, section « Filtrer » et appel à l\'action final de la page Projets.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('pj.hero_title')->label('Hero — titre'),
                        Textarea::make('pj.hero_subtitle')->label('Hero — sous-titre')->rows(2)->columnSpanFull(),
                        TextInput::make('pj.filter_eyebrow')->label('Filtre — sur-titre'),
                        TextInput::make('pj.filter_title')->label('Filtre — titre'),
                        TextInput::make('pj.cta_title')->label('Appel à l\'action — titre')->columnSpanFull(),
                        Textarea::make('pj.cta_subtitle')->label('Appel à l\'action — sous-titre')->rows(2)->columnSpanFull(),
                    ]),

                Section::make('Page Blog — titres')
                    ->description('Hero et en-tête « Articles en vedette » de la page Blog.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('bl.hero_title')->label('Hero — titre'),
                        Textarea::make('bl.hero_subtitle')->label('Hero — sous-titre')->rows(2)->columnSpanFull(),
                        TextInput::make('bl.featured_eyebrow')->label('En vedette — sur-titre'),
                        TextInput::make('bl.featured_title')->label('En vedette — titre'),
                    ]),

                Section::make('Page Contact — titres des sections')
                    ->description('Le hero de la page Contact s\'édite dans « Coordonnées » (Titre / Sous-titre page Contact). Ici : les en-têtes des sections.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('ct.join_eyebrow')->label('« Comment me joindre » — sur-titre'),
                        TextInput::make('ct.join_title')->label('— titre'),
                        TextInput::make('ct.join_accent')->label('— accent'),
                        Textarea::make('ct.join_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('ct.form_eyebrow')->label('« Formulaire » — sur-titre'),
                        TextInput::make('ct.form_title')->label('— titre'),
                        TextInput::make('ct.form_accent')->label('— accent'),
                        Textarea::make('ct.form_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('ct.why_eyebrow')->label('« Pourquoi me contacter » — sur-titre'),
                        TextInput::make('ct.why_title')->label('— titre'),
                        TextInput::make('ct.why_accent')->label('— accent'),
                        Textarea::make('ct.why_subtitle')->label('— sous-titre')->rows(2)->columnSpanFull(),

                        TextInput::make('ct.faq_eyebrow')->label('« Questions fréquentes » — sur-titre'),
                        TextInput::make('ct.faq_title')->label('— titre'),
                        TextInput::make('ct.faq_accent')->label('— accent'),
                    ]),

                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo.title')->label('Titre SEO'),
                        Textarea::make('seo.description')->label('Description SEO')->rows(2),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($this->textFields() as [$group, $key]) {
            Setting::set($group, $key, data_get($state, "$group.$key") ?? '', 'text');
        }

        foreach ($this->jsonFields() as [$group, $key]) {
            Setting::set($group, $key, data_get($state, "$group.$key") ?? [], 'json');
        }

        Notification::make()
            ->title('Réglages enregistrés')
            ->body('Les changements sont visibles immédiatement sur le site.')
            ->success()
            ->send();
    }

    /**
     * Bouton de diagnostic : envoie un email de test SYNCHRONE à l'adresse
     * admin (MAIL_FROM_ADDRESS). Permet de vérifier en un clic que l'envoi
     * d'email fonctionne en production — l'erreur exacte s'affiche en cas d'échec.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('testEmail')
                ->label('Envoyer un email de test')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->action('sendTestEmail'),
        ];
    }

    public function sendTestEmail(): void
    {
        $admin = config('mail.from.address');

        if (empty($admin)) {
            Notification::make()
                ->title('Adresse admin manquante')
                ->body('MAIL_FROM_ADDRESS n\'est pas configurée sur le serveur.')
                ->danger()
                ->send();

            return;
        }

        try {
            Mail::raw(
                "Ceci est un email de test envoyé depuis le back-office du portfolio.\n\n"
                . "Si vous le recevez, la configuration d'envoi d'email fonctionne : les notifications "
                . "de contact, d'inscription newsletter et de publication d'article seront bien livrées.",
                fn ($mail) => $mail->to($admin)->subject('✅ Test email — Portfolio')
            );

            Notification::make()
                ->title('Email de test envoyé')
                ->body("Vérifiez la boîte {$admin} (pensez aux spams).")
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Échec de l\'envoi')
                ->body('Erreur d\'envoi : ' . $e->getMessage())
                ->danger()
                ->persistent()
                ->send();
        }
    }
}
