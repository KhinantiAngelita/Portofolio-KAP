{{-- resources/views/admin/learning/_card.blade.php --}}
{{-- Partial: satu task card untuk kanban board --}}

@php
    $catMap   = ['design'=>'🎨','dev'=>'💻','motion'=>'✨','video'=>'🎬','uiux'=>'🖥','other'=>'📌'];
    $catLabel = ['design'=>'Design','dev'=>'Dev','motion'=>'Motion','video'=>'Video','uiux'=>'UI/UX','other'=>'Other'];
    $daysLeft = $plan->days_left;
    $deadlineClass = '';
    if ($plan->deadline) {
        $deadlineClass = $plan->is_overdue ? 'overdue' : ($daysLeft <= 3 ? 'soon' : 'ok');
    }
    $tags = is_array($plan->tags) ? $plan->tags : [];
@endphp

<div class="task-card"
     data-id="{{ $plan->id }}"
     data-cat="{{ $plan->skill_category }}"
     data-title="{{ strtolower($plan->title) }}"
     draggable="true"
     ondragstart="draggingId={{ $plan->id }}"
     onclick="openEditModal({{ $plan->id }})"
     style="animation-delay: {{ ($i ?? 0) * 0.04 }}s;">

    <div class="task-card-top">
        <div class="task-title">{{ $plan->title }}</div>
        <button class="task-menu-btn"
                onclick="event.stopPropagation(); openDeleteModal({{ $plan->id }}, '{{ addslashes($plan->title) }}')"
                title="Delete">✕</button>
    </div>

    @if($plan->description)
    <div class="task-desc">{{ $plan->description }}</div>
    @endif

    <div class="task-meta">
        <span class="task-cat {{ $plan->skill_category }}">
            {{ $catMap[$plan->skill_category] ?? '📌' }} {{ $catLabel[$plan->skill_category] ?? $plan->skill_category }}
        </span>
        <span class="priority-dot {{ $plan->priority }}"></span>
        <span class="priority-label">{{ ucfirst($plan->priority) }}</span>

        @if($plan->deadline)
        <span class="task-deadline {{ $deadlineClass }}" style="margin-left:auto;">
            {{ $plan->is_overdue ? '⚠' : '📅' }}
            {{ $plan->is_overdue ? 'Overdue' : ($daysLeft == 0 ? 'Today' : ($daysLeft < 0 ? abs($daysLeft).'d ago' : $daysLeft.'d left')) }}
        </span>
        @endif
    </div>

    {{-- Progress bar --}}
    @if($plan->status !== 'todo' || $plan->progress > 0)
    <div class="task-progress">
        <div class="task-progress-top">
            <span class="task-progress-label">Progress</span>
            <span class="task-progress-pct">{{ $plan->progress }}%</span>
        </div>
        <div class="task-progress-bar">
            <div class="task-progress-fill" style="width:{{ $plan->progress }}%"></div>
        </div>
    </div>
    @endif

    {{-- Tags --}}
    @if(count($tags))
    <div class="task-tags">
        @foreach(array_slice($tags, 0, 4) as $tag)
            <span class="task-tag">{{ $tag }}</span>
        @endforeach
    </div>
    @endif

    @if($plan->estimated_hours)
    <div class="task-footer">
        <span class="task-footer-hours">⏱ {{ $plan->actual_hours ?? 0 }}/{{ $plan->estimated_hours }}h</span>
        @if($plan->resource_url)
        <a href="{{ $plan->resource_url }}" target="_blank"
           onclick="event.stopPropagation()"
           style="margin-left:auto; font-size:11px; color:var(--purple); text-decoration:none; font-weight:600;">
            Resource ↗
        </a>
        @endif
    </div>
    @endif
</div>