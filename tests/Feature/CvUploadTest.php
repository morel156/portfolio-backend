<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CvUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploading_a_cv_pdf_stores_a_usable_path(): void
    {
        Storage::fake('public');
        $user = User::firstOrCreate(
            ['email' => 'it@eklasolutions.tech'],
            ['name' => 'Admin', 'password' => bcrypt('secret')]
        );
        $this->actingAs($user);

        Livewire::test(ManageSiteSettings::class)
            ->set('data.about.cvFile', UploadedFile::fake()->create('mon-cv.pdf', 200, 'application/pdf'))
            ->call('save')
            ->assertHasNoErrors();

        $stored = Setting::get('about', 'cvFile');

        // Normalise (string ou tableau) et vérifie que le fichier existe sur le disque.
        $path = is_array($stored) ? ($stored[0] ?? null) : $stored;
        $this->assertNotEmpty($path, 'Un chemin de fichier doit être stocké.');
        Storage::disk('public')->assertExists($path);
        $this->assertStringStartsWith('cv/', $path);
    }
}
