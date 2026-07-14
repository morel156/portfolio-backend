<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $table = 'blog_posts';

    protected $fillable = [
        'slug', 'title', 'excerpt', 'content', 'category', 'author', 'tags',
        'featured_image', 'images', 'video', 'video_url',
        'reading_time', 'views', 'featured', 'published', 'published_at', 'notified_at'
    ];

    protected $casts = [
        'tags' => 'array',
        'images' => 'array',
        'featured' => 'boolean',
        'published' => 'boolean',
        'published_at' => 'datetime',
        'notified_at' => 'datetime',
    ];
}
