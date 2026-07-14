<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = [
        'email', 'token', 'confirmed', 'ip', 'unsubscribed_at',
    ];

    protected $casts = [
        'confirmed' => 'boolean',
        'unsubscribed_at' => 'datetime',
    ];

    /** Only subscribers who are still opted-in. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('unsubscribed_at');
    }
}
