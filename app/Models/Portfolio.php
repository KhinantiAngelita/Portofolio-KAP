<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'thumbnail_url',
        'live_url',
        'tools_used',
        'year',
        'status',
        'is_featured',
        'show_live_url',
        'meta_title',
        'meta_description',
        'order',
    ];

    protected $casts = [
        'tools_used'    => 'array',   // otomatis cast JSON <-> PHP array
        'is_featured'   => 'boolean',
        'show_live_url' => 'boolean',
        'year'          => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function media()
    {
        return $this->hasMany(PortfolioMedia::class)->orderBy('order');
    }

    // ── Scopes ──────────────────────────────────────────────────

    /** Hanya item yang sudah published */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /** Hanya item yang di-featured */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /** Filter by kategori slug */
    public function scopeByCategory($query, string $slug)
    {
        return $query->whereHas('category', fn($q) => $q->where('slug', $slug));
    }

    // ── Accessors ────────────────────────────────────────────────

    /** URL lengkap thumbnail — fallback ke placeholder kalau kosong */
    public function getThumbnailAttribute(): string
    {
        if ($this->thumbnail_url) {
            return Storage::disk('public')->url($this->thumbnail_url);
        }
        return 'https://placehold.co/600x400/DDD0FF/4A4060?text=' . urlencode($this->title);
    }

    /** Meta title fallback ke title biasa */
    public function getMetaTitleValueAttribute(): string
    {
        return $this->meta_title ?: $this->title;
    }
}