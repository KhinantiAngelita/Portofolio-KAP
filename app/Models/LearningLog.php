<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningLog extends Model
{
    protected $fillable = [
        'learning_plan_id', 'log_date', 'hours_spent',
        'progress_before', 'progress_after', 'note', 'mood',
    ];

    protected $casts = ['log_date' => 'date'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(LearningPlan::class, 'learning_plan_id');
    }
}