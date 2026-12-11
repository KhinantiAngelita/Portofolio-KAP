<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Certificate extends Model
{
    protected $fillable = [
        'title',
        'issuer',
        'category',
        'credential_id',
        'credential_url',
        'thumbnail',
        'issued_at',
        'expired_at',
        'description',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'issued_at'   => 'date',
        'expired_at'  => 'date',
        'is_featured' => 'boolean',
    ];

    // ── Scopes ─────────────────────────────────────────────
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('issued_at');
    }

    // ── Helpers ─────────────────────────────────────────────
    public function isExpired(): bool
    {
        return $this->expired_at && $this->expired_at->isPast();
    }

    public function thumbnailUrl(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        return '';
    }

    // ── All distinct categories used ────────────────────────
    public static function allCategories(): array
    {
        return static::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->toArray();
    }
}