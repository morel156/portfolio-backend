<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'session_id', 'path', 'referrer', 'ip', 'user_agent',
        'device', 'browser', 'country', 'city',
    ];
}
