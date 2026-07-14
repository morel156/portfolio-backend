<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = ['title', 'institution', 'field_of_study', 'year', 'description', 'badge', 'order'];

    protected $casts = [
        'year' => 'integer',
    ];
}
