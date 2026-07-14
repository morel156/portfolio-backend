<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company', 'position', 'description', 'period', 'tags', 'location',
        'start_date', 'end_date', 'current', 'order'
    ];

    protected $casts = [
        'current' => 'boolean',
        'tags' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
