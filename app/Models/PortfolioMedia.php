<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PortfolioMedia extends Model
{
    protected $fillable = [
        'portfolio_id',
        'media_url',
        'media_type',
        'video_embed_url',
        'caption',
        'order',
    ];

    public function portfolio()
    {
        return $this->belongsTo(Portfolio::class);
    }

    public function getUrlAttribute(): string
    {
        if ($this->media_type === 'video') {
            return $this->video_embed_url ?? '';
        }
        return Storage::disk('public')->url($this->media_url);
    }
}