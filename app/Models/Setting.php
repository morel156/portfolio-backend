<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type'];

    /**
     * Get a decoded setting value.
     */
    public static function get(string $group, string $key, $default = null)
    {
        $row = static::where('group', $group)->where('key', $key)->first();
        if (! $row) {
            return $default;
        }
        return static::decode($row->value);
    }

    /**
     * Set (create or update) a setting value.
     */
    public static function set(string $group, string $key, $value, string $type = 'text'): void
    {
        static::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => is_string($value) && $type !== 'json' ? $value : json_encode($value), 'type' => $type]
        );
        Cache::forget('settings.all');
    }

    /**
     * Return all settings as a nested array: [group => [key => value]].
     */
    public static function allGrouped(): array
    {
        return Cache::rememberForever('settings.all', function () {
            $out = [];
            foreach (static::all() as $s) {
                $out[$s->group][$s->key] = static::decode($s->value);
            }
            return $out;
        });
    }

    public static function decode($value)
    {
        if ($value === null) {
            return null;
        }
        $decoded = json_decode($value, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
    }
}
