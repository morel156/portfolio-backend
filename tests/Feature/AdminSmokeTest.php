<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'it@eklasolutions.tech'],
            ['name' => 'Admin', 'password' => bcrypt('EklaPortfolio@2026')]
        );

        $this->actingAs($user);

        $paths = [
            '/admin',
            '/admin/manage-site-settings',
            '/admin/contacts',
            '/admin/visitors',
            '/admin/settings',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/skills/create',
            '/admin/blog-posts/create',
            '/admin/testimonials/create',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);
            $this->assertContains(
                $response->getStatusCode(),
                [200],
                "Path $path returned {$response->getStatusCode()}"
            );
        }
    }
}
