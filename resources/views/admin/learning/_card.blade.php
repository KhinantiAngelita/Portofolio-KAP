{{-- resources/views/admin/learning/_card.blade.php --}}
{{-- Partial: satu task card untuk kanban board --}}

@php
    $catMap   = ['design'=>'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.65-.75 1.65-1.69 0-.43-.18-.83-.44-1.12-.29-.29-.44-.65-.44-1.13a1.64 1.64 0 0 1 1.67-1.67h2c3.05 0 5.55-2.5 5.55-5.55C21.97 6.01 17.46 2 12 2z"/></svg>','dev'=>'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>','motion'=>'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>','video'=>'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/></svg>','uiux'=>'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>','other'=>'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><line x1="12" y1="17" x2="12" y2="22"/><path d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V6h1a2 2 0 0 0 0-4H8a2 2 0 0 0 0 4h1v4.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24Z"/></svg>'];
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
            {!! $catMap[$plan->skill_category] ?? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><line x1="12" y1="17" x2="12" y2="22"/><path d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V6h1a2 2 0 0 0 0-4H8a2 2 0 0 0 0 4h1v4.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24Z"/></svg>' !!} {{ $catLabel[$plan->skill_category] ?? $plan->skill_category }}
        </span>
        <span class="priority-dot {{ $plan->priority }}"></span>
        <span class="priority-label">{{ ucfirst($plan->priority) }}</span>

        @if($plan->deadline)
        <span class="task-deadline {{ $deadlineClass }}" style="margin-left:auto;">
            @if($plan->is_overdue)
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            @else
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            @endif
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