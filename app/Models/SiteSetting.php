<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    /**
     * In-memory per-request cache to avoid repeated filesystem/cache reads
     * when SiteSetting::get() is called dozens of times in a single request.
     */
    private static ?array $memoryCache = null;

    /**
     * Get a single setting value by key.
     * Cached in memory per request + 1 hour in Cache store.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allKeyed();
        return $settings[$key] ?? $default;
    }

    /**
     * Set / update a setting and clear both memory and persistent caches.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$memoryCache = null;
        Cache::forget('site_settings');
    }

    /**
     * Get all settings as key→value array (cached in memory per request + 1 hour in Cache).
     * Returns empty array safely if table doesn't exist yet.
     */
    public static function allKeyed(): array
    {
        if (static::$memoryCache !== null) {
            return static::$memoryCache;
        }

        try {
            return static::$memoryCache = Cache::remember('site_settings', 3600, function () {
                return static::query()->pluck('value', 'key')->toArray();
            });
        } catch (\Exception $e) {
            return [];
        }
    }
}