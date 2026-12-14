<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    /**
     * Get a single setting value by key.
     * Cached for 1 hour.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            $settings = Cache::remember('site_settings', 3600, function () {
                return static::all()->pluck('value', 'key')->toArray();
            });
            return $settings[$key] ?? $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Set / update a setting and clear cache.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('site_settings');
    }

    /**
     * Get all settings as key→value array (cached per request/hour to avoid extra DB round-trips).
     * Returns empty array safely if table doesn't exist yet.
     */
    public static function allKeyed(): array
    {
        try {
            return Cache::remember('site_settings', 3600, function () {
                return static::all()->pluck('value', 'key')->toArray();
            });
        } catch (\Exception $e) {
            return [];
        }
    }
}