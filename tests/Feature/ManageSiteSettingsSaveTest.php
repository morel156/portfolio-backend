<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManageSiteSettingsSaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_the_form_persists_changed_values(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'it@eklasolutions.tech'],
            ['name' => 'Admin', 'password' => bcrypt('secret')]
        );
        $this->actingAs($user);

        Livewire::test(ManageSiteSettings::class)
            ->set('data.hero.headlineLine1', 'PHRASE_MODIFIEE_ADMIN')
            ->set('data.social.github', 'https://github.com/NOUVEAU-LIEN')
            ->set('data.navbar.links', [
                ['label' => 'Accueil', 'href' => '/'],
                ['label' => 'Nouveau', 'href' => '/nouveau'],
            ])
            ->set('data.home.services_headline', 'TITRE_SERVICES_MODIFIE')
            ->set('data.home.process_steps', [
                ['num' => '01', 'title' => 'Étape modifiée', 'desc' => 'Nouvelle description'],
            ])
            ->set('data.about.philosophyHeadline', 'PHILO_MODIFIEE')
            ->set('data.about.storyParagraphs', [
                ['text' => 'Paragraphe un'],
                ['text' => 'Paragraphe deux'],
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('PHRASE_MODIFIEE_ADMIN', Setting::get('hero', 'headlineLine1'));
        $this->assertSame('https://github.com/NOUVEAU-LIEN', Setting::get('social', 'github'));
        $this->assertSame(
            [['label' => 'Accueil', 'href' => '/'], ['label' => 'Nouveau', 'href' => '/nouveau']],
            Setting::get('navbar', 'links')
        );
        $this->assertSame('TITRE_SERVICES_MODIFIE', Setting::get('home', 'services_headline'));
        $this->assertSame(
            [['num' => '01', 'title' => 'Étape modifiée', 'desc' => 'Nouvelle description']],
            Setting::get('home', 'process_steps')
        );
        $this->assertSame('PHILO_MODIFIEE', Setting::get('about', 'philosophyHeadline'));
        $this->assertSame(
            [['text' => 'Paragraphe un'], ['text' => 'Paragraphe deux']],
            Setting::get('about', 'storyParagraphs')
        );
    }
}
