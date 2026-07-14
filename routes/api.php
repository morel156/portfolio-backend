<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\NewsletterController;

// Public API routes
Route::middleware('api')->group(function () {
    // Site settings (editable content: hero H1, navbar, contact, social, seo...)
    Route::get('/settings', [SettingController::class, 'index']);

    // Visitor tracking (rate-limited to curb flooding)
    Route::post('/track', [VisitorController::class, 'store'])
        ->middleware('throttle:60,1');

    // Projects
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{slug}', [ProjectController::class, 'show']);

    // Skills
    Route::get('/skills', [SkillController::class, 'index']);
    Route::get('/skills/{category}', [SkillController::class, 'byCategory']);

    // Blog
    Route::get('/blog', [BlogPostController::class, 'index']);
    Route::get('/blog/{slug}', [BlogPostController::class, 'show']);
    Route::get('/blog/category/{category}', [BlogPostController::class, 'byCategory']);

    // Experiences
    Route::get('/experiences', [ExperienceController::class, 'index']);

    // Formations
    Route::get('/formations', [FormationController::class, 'index']);

    // Testimonials
    Route::get('/testimonials', [TestimonialController::class, 'index']);

    // Services
    Route::get('/services', [ServiceController::class, 'index']);

    // Contact (POST) — rate-limited against spam bots
    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,1');

    // Newsletter subscription (POST) — rate-limited against spam bots
    Route::post('/newsletter', [NewsletterController::class, 'store'])
        ->middleware('throttle:5,1');
});
