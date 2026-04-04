<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningMilestone extends Model
{
    protected $fillable = ['learning_plan_id', 'title', 'is_completed', 'order'];

    protected $casts = ['is_completed' => 'boolean'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(LearningPlan::class, 'learning_plan_id');
    }
}