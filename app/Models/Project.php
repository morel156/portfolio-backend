<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'description', 'problem', 'solution', 'impact',
        'category', 'year', 'stats',
        'technologies', 'demo_url', 'github_url', 'featured_image', 'images',
        'featured', 'order'
    ];

    protected $casts = [
        'technologies' => 'array',
        'images' => 'array',
        'stats' => 'array',
        'featured' => 'boolean',
        'year' => 'integer',
    ];
}
