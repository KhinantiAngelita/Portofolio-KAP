<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningPlan extends Model
{
    protected $fillable = [
        'title', 'description', 'notes', 'skill_category', 'status',
        'priority', 'progress', 'deadline', 'resource_url', 'resource_links',
        'tags', 'estimated_hours', 'actual_hours', 'cover_color', 'emoji',
        'streak_days', 'last_activity_date', 'promoted_to_portfolio',
        'portfolio_id', 'difficulty', 'target_sessions', 'completed_sessions',
    ];

    protected $casts = [
        'tags'                  => 'array',
        'resource_links'        => 'array',
        'deadline'              => 'date',
        'last_activity_date'    => 'date',
        'promoted_to_portfolio' => 'boolean',
    ];

    public function milestones(): HasMany
    {
        return $this->hasMany(LearningMilestone::class)->orderBy('order');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LearningLog::class)->orderByDesc('log_date');
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->deadline &&
               $this->deadline->isPast() &&
               $this->status !== 'done';
    }

    public function getMilestoneProgressAttribute(): int
    {
        $total = $this->milestones()->count();
        if (!$total) return 0;
        $done = $this->milestones()->where('is_completed', true)->count();
        return (int) round($done / $total * 100);
    }

    public function getTotalHoursLoggedAttribute(): float
    {
        return (float) $this->logs()->sum('hours_spent');
    }
}