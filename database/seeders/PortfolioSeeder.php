<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/content.json');
        if (! file_exists($path)) {
            $this->command->error("content.json introuvable : $path");
            return;
        }

        $data = json_decode(file_get_contents($path), true);

        $this->seedSettings($data['settings'] ?? []);
        $this->seedProjects($data['projects'] ?? []);
        $this->seedServices($data['services'] ?? []);
        $this->seedSkills($data['skills'] ?? []);
        $this->seedTestimonials($data['testimonials'] ?? []);
        $this->seedExperiences($data['experiences'] ?? []);
        $this->seedFormations($data['formations'] ?? []);
        $this->seedBlog($data['blog'] ?? []);

        $this->command->info('Portfolio seedé avec succès.');
    }

    protected function seedSettings(array $settings): void
    {
        foreach ($settings as $group => $pairs) {
            if (! is_array($pairs)) {
                continue;
            }
            foreach ($pairs as $key => $value) {
                if (is_array($value)) {
                    Setting::set($group, $key, $value, 'json');
                } else {
                    Setting::set($group, $key, (string) $value, 'text');
                }
            }
        }
    }

    protected function seedProjects(array $rows): void
    {
        foreach ($rows as $i => $r) {
            Project::updateOrCreate(
                ['slug' => $r['slug'] ?? Str::slug($r['title'])],
                [
                    'title' => $r['title'] ?? '',
                    'description' => $r['description'] ?? '',
                    'problem' => $r['problem'] ?? '',
                    'solution' => $r['solution'] ?? '',
                    'impact' => $r['impact'] ?? null,
                    'category' => $r['category'] ?? null,
                    'year' => $r['year'] ?? null,
                    'stats' => $r['stats'] ?? null,
                    'technologies' => $r['technologies'] ?? [],
                    'demo_url' => $r['demo_url'] ?: null,
                    'github_url' => $r['github_url'] ?: null,
                    'featured' => $r['featured'] ?? false,
                    'order' => $r['order'] ?? $i,
                ]
            );
        }
    }

    protected function seedServices(array $rows): void
    {
        foreach ($rows as $i => $r) {
            Service::updateOrCreate(
                ['title' => $r['title']],
                [
                    'slug' => $r['slug'] ?? Str::slug($r['title']),
                    'description' => $r['description'] ?? '',
                    'technologies' => $r['technologies'] ?? [],
                    'gain' => $r['gain'] ?? null,
                    'icon' => $r['icon'] ?? null,
                    'order' => $r['order'] ?? $i,
                ]
            );
        }
    }

    protected function seedSkills(array $rows): void
    {
        foreach ($rows as $i => $r) {
            Skill::updateOrCreate(
                ['name' => $r['name']],
                [
                    'category' => $r['category'] ?? 'other',
                    'proficiency' => $r['proficiency'] ?? 80,
                    'order' => $r['order'] ?? $i,
                ]
            );
        }
    }

    protected function seedTestimonials(array $rows): void
    {
        foreach ($rows as $i => $r) {
            Testimonial::updateOrCreate(
                ['author_name' => $r['author_name'], 'author_role' => $r['author_role']],
                [
                    'content' => $r['content'] ?? '',
                    'rating' => $r['rating'] ?? 5,
                    'order' => $i,
                    'published' => true,
                ]
            );
        }
    }

    protected function seedExperiences(array $rows): void
    {
        foreach ($rows as $i => $r) {
            Experience::updateOrCreate(
                ['company' => $r['company'], 'position' => $r['position']],
                [
                    'description' => $r['description'] ?? '',
                    'period' => $r['period'] ?? null,
                    'tags' => $r['tags'] ?? [],
                    'location' => $r['location'] ?? null,
                    'start_date' => $r['start_date'] ?? now()->toDateString(),
                    'end_date' => $r['end_date'] ?? null,
                    'current' => $r['current'] ?? false,
                    'order' => $i,
                ]
            );
        }
    }

    protected function seedFormations(array $rows): void
    {
        foreach ($rows as $i => $r) {
            Formation::updateOrCreate(
                ['title' => $r['title'], 'institution' => $r['institution']],
                [
                    'field_of_study' => $r['field_of_study'] ?? null,
                    'year' => $r['year'] ?? (int) date('Y'),
                    'description' => $r['description'] ?? null,
                    'badge' => $r['badge'] ?? null,
                    'order' => $i,
                ]
            );
        }
    }

    protected function seedBlog(array $rows): void
    {
        foreach ($rows as $i => $r) {
            BlogPost::updateOrCreate(
                ['slug' => $r['slug'] ?? Str::slug($r['title'])],
                [
                    'title' => $r['title'] ?? '',
                    'excerpt' => $r['excerpt'] ?? '',
                    'content' => $r['content'] ?? '',
                    'category' => $r['category'] ?? 'general',
                    'author' => $r['author'] ?? null,
                    'tags' => $r['tags'] ?? [],
                    'reading_time' => $r['reading_time'] ?? 5,
                    'views' => $r['views'] ?? 0,
                    'featured' => $r['featured'] ?? false,
                    'published' => true,
                    'published_at' => now()->subDays($i),
                ]
            );
        }
    }
}
