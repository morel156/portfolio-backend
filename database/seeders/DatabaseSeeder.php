<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Skill;
use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Testimonial;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Projects
        Project::create([
            'slug' => 'e-commerce-platform',
            'title' => 'E-Commerce Platform',
            'description' => 'Full-stack e-commerce solution with payment integration',
            'problem' => 'Client needed scalable platform for 1000+ daily transactions',
            'solution' => 'Built Laravel API with React frontend, PostgreSQL, Redis caching',
            'impact' => '40% faster checkout, 99.9% uptime',
            'technologies' => ['React', 'Laravel', 'PostgreSQL', 'Redis', 'Stripe'],
            'demo_url' => 'https://demo.example.com',
            'github_url' => 'https://github.com/example/ecommerce',
            'featured' => true,
            'order' => 1,
        ]);

        Project::create([
            'slug' => 'data-pipeline',
            'title' => 'Real-Time Data Pipeline',
            'description' => 'ETL pipeline processing 10M+ events daily',
            'problem' => 'Batch processing causing 24-hour delay in analytics',
            'solution' => 'Built Apache Kafka + Python ETL with real-time dashboards',
            'impact' => 'Real-time insights, 60% cost reduction',
            'technologies' => ['Python', 'Kafka', 'PostgreSQL', 'Grafana', 'Kubernetes'],
            'featured' => true,
            'order' => 2,
        ]);

        // Skills - Frontend
        Skill::create(['name' => 'React', 'category' => 'frontend', 'proficiency' => 95, 'order' => 1]);
        Skill::create(['name' => 'Next.js', 'category' => 'frontend', 'proficiency' => 90, 'order' => 2]);
        Skill::create(['name' => 'TypeScript', 'category' => 'frontend', 'proficiency' => 88, 'order' => 3]);
        Skill::create(['name' => 'Tailwind CSS', 'category' => 'frontend', 'proficiency' => 92, 'order' => 4]);

        // Skills - Backend
        Skill::create(['name' => 'Laravel', 'category' => 'backend', 'proficiency' => 92, 'order' => 1]);
        Skill::create(['name' => 'Node.js', 'category' => 'backend', 'proficiency' => 85, 'order' => 2]);
        Skill::create(['name' => 'Python Backend', 'category' => 'backend', 'proficiency' => 88, 'order' => 3]);
        Skill::create(['name' => 'Docker', 'category' => 'backend', 'proficiency' => 85, 'order' => 4]);

        // Skills - Data
        Skill::create(['name' => 'SQL', 'category' => 'data', 'proficiency' => 90, 'order' => 1]);
        Skill::create(['name' => 'Python Data', 'category' => 'data', 'proficiency' => 87, 'order' => 2]);
        Skill::create(['name' => 'Apache Spark', 'category' => 'data', 'proficiency' => 80, 'order' => 3]);
        Skill::create(['name' => 'Airflow', 'category' => 'data', 'proficiency' => 82, 'order' => 4]);

        // Blog Posts
        BlogPost::create([
            'slug' => 'building-scalable-apis',
            'title' => 'Building Scalable APIs with Laravel',
            'excerpt' => 'Learn best practices for architecting production-ready APIs',
            'content' => 'In this comprehensive guide, we explore the principles of building scalable APIs...',
            'category' => 'backend',
            'tags' => ['Laravel', 'API', 'Performance'],
            'reading_time' => 8,
            'published' => true,
            'published_at' => now()->subDays(5),
        ]);

        // Experience
        Experience::create([
            'company' => 'Tech Corp',
            'position' => 'Senior Full Stack Developer',
            'description' => 'Led development of microservices architecture serving 1M+ users',
            'location' => 'San Francisco, CA',
            'start_date' => '2022-01-15',
            'current' => true,
            'order' => 1,
        ]);

        Experience::create([
            'company' => 'Startup Inc',
            'position' => 'Full Stack Developer',
            'description' => 'Built complete SaaS platform from scratch using React and Laravel',
            'location' => 'Remote',
            'start_date' => '2020-06-01',
            'end_date' => '2021-12-31',
            'current' => false,
            'order' => 2,
        ]);

        // Formations
        Formation::create([
            'title' => 'Bachelor of Science',
            'institution' => 'University of Technology',
            'field_of_study' => 'Computer Science',
            'year' => 2019,
            'order' => 1,
        ]);

        // Testimonials
        Testimonial::create([
            'author_name' => 'John Smith',
            'author_role' => 'CEO at TechCorp',
            'content' => 'Exceptional developer who delivered beyond expectations. Highly recommended!',
            'rating' => 5,
            'order' => 1,
            'published' => true,
        ]);

        Testimonial::create([
            'author_name' => 'Sarah Johnson',
            'author_role' => 'Product Manager',
            'content' => 'Great communication and technical skills. A pleasure to work with.',
            'rating' => 5,
            'order' => 2,
            'published' => true,
        ]);

        // Services
        Service::create([
            'title' => 'Full Stack Development',
            'description' => 'End-to-end web application development with modern technologies',
            'icon' => '⚙️',
            'order' => 1,
        ]);

        Service::create([
            'title' => 'Data Engineering',
            'description' => 'ETL pipelines and data infrastructure solutions',
            'icon' => '📊',
            'order' => 2,
        ]);

        Service::create([
            'title' => 'Technical Consulting',
            'description' => 'Architecture review and optimization strategies',
            'icon' => '💡',
            'order' => 3,
        ]);
    }
}
