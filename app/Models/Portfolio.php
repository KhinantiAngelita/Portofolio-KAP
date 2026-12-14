<?php

namespace App\Models;

use App\Http\Controllers\ArtworkController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    use HasFactory;

    public const WORK_TYPES = [
        'Feeds',
        'Banner',
        'Carousel',
        'Story',
        'Poster',
        'Branding / Logo',
        'Thumbnail',
        'UI Design',
        'Landing Page',
        'Web App',
        'Motion / Video',
    ];

    protected $fillable = [
        'category_id',
        'work_type',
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

    /** Semua URL gambar slide secara berurutan (Cover + Carousel Media) */
    public function getAllSlideUrlsAttribute(): array
    {
        $urls = [];
        if ($this->thumbnail_url) {
            $urls[] = str_starts_with($this->thumbnail_url, 'http')
                ? $this->thumbnail_url
                : Storage::url($this->thumbnail_url);
        }

        $mediaItems = $this->relationLoaded('media') ? $this->media : $this->media()->get();
        foreach ($mediaItems as $m) {
            if ($m->media_type === 'image' && $m->media_url) {
                $url = str_starts_with($m->media_url, 'http')
                    ? $m->media_url
                    : Storage::url($m->media_url);
                if (!in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }

        return $urls;
    }

    /** Public watermarked URL untuk satu path gambar portfolio */
    public static function publicImageUrl(?string $path): ?string
    {
        if (!$path) return null;
        if (str_starts_with($path, 'http')) return $path;

        $wm = SiteSetting::get('protect_watermark', '1') === '1';

        // Direct CDN/Storage fast-path when watermark is OFF or PHP-GD is unavailable (e.g. Vercel serverless)
        if (!$wm || !extension_loaded('gd')) {
            return Storage::disk('public')->url($path);
        }

        return route('artwork.show', ['token' => ArtworkController::encodeToken($path), 'wm' => '1']);
    }

    /** Public watermarked thumbnail URL */
    public function getPublicThumbnailUrlAttribute(): ?string
    {
        return self::publicImageUrl($this->thumbnail_url);
    }

    /** Semua URL slide publik dengan watermark KAP diagonal permanen */
    public function getPublicSlideUrlsAttribute(): array
    {
        $urls = [];
        if ($this->thumbnail_url) {
            $urls[] = self::publicImageUrl($this->thumbnail_url);
        }

        $mediaItems = $this->relationLoaded('media') ? $this->media : $this->media()->get();
        foreach ($mediaItems as $m) {
            if ($m->media_type === 'image' && $m->media_url) {
                $url = self::publicImageUrl($m->media_url);
                if ($url && !in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }

        return $urls;
    }
}