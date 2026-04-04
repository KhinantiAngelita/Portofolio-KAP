<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon', 'order'];

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function publishedPortfolios()
    {
        return $this->hasMany(Portfolio::class)->where('status', 'published');
    }
}