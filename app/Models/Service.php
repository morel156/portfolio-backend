<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'technologies', 'gain', 'icon', 'order'];

    protected $casts = [
        'technologies' => 'array',
    ];
}
