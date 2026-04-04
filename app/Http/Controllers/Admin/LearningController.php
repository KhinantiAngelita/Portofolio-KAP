<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningPlan;
use App\Models\LearningMilestone;
use App\Models\LearningLog;
use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LearningController extends Controller
{
    // ── INDEX ─────────────────────────────────────────────────────────────
    public function index()
    {
        $plans = LearningPlan::with(['milestones', 'logs'])->latest()->get();

        $byStatus = [
            'todo'        => $plans->where('status', 'todo')->values(),
            'in_progress' => $plans->where('status', 'in_progress')->values(),
            'done'        => $plans->where('status', 'done')->values(),
        ];

        $stats = [
            'total'       => $plans->count(),
            'done'        => $plans->where('status', 'done')->count(),
            'in_progress' => $plans->where('status', 'in_progress')->count(),
            'todo'        => $plans->where('status', 'todo')->count(),
            'overdue'     => $plans->filter(fn($p) => $p->is_overdue)->count(),
            'total_hours' => round($plans->sum(fn($p) => $p->total_hours_logged), 1),
            'promoted'    => $plans->where('promoted_to_portfolio', true)->count(),
        ];

        // Weekly activity (last 7 days)
        $weeklyActivity = LearningLog::where('log_date', '>=', Carbon::now()->subDays(6))
            ->selectRaw('log_date, SUM(hours_spent) as hours, COUNT(*) as sessions')
            ->groupBy('log_date')
            ->orderBy('log_date')
            ->get()
            ->keyBy(fn($l) => $l->log_date->format('Y-m-d'));

        return view('admin.learning.index', compact('plans', 'byStatus', 'stats', 'weeklyActivity'));
    }

    // ── SHOW (detail page) ────────────────────────────────────────────────
    public function show(LearningPlan $learning)
    {
        $learning->load(['milestones', 'logs', 'portfolio']);
        $categories = Category::orderBy('order')->get();
        return view('admin.learning.show', compact('learning', 'categories'));
    }

    // ── STORE ─────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'notes'            => 'nullable|string',
            'skill_category'   => 'required|string',
            'status'           => 'required|in:todo,in_progress,done',
            'priority'         => 'required|in:low,medium,high',
            'difficulty'       => 'nullable|in:beginner,intermediate,advanced',
            'progress'         => 'nullable|integer|min:0|max:100',
            'deadline'         => 'nullable|date',
            'resource_url'     => 'nullable|url',
            'tags'             => 'nullable|string',
            'estimated_hours'  => 'nullable|numeric|min:0',
            'actual_hours'     => 'nullable|numeric|min:0',
            'emoji'            => 'nullable|string|max:10',
            'cover_color'      => 'nullable|string|max:20',
            'target_sessions'  => 'nullable|integer|min:1',
        ]);

        $data['tags'] = $request->tags
            ? array_map('trim', explode(',', $request->tags))
            : [];

        if ($data['status'] === 'done') $data['progress'] = 100;

        $plan = LearningPlan::create($data);

        // Store milestones if provided
        if ($request->has('milestones')) {
            foreach (array_filter($request->milestones) as $i => $ms) {
                LearningMilestone::create([
                    'learning_plan_id' => $plan->id,
                    'title'            => $ms,
                    'order'            => $i,
                ]);
            }
        }

        return redirect()->route('admin.learning.index')
                         ->with('success', 'Skill plan added!');
    }

    // ── UPDATE ────────────────────────────────────────────────────────────
    public function update(Request $request, LearningPlan $learning)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'notes'            => 'nullable|string',
            'skill_category'   => 'required|string',
            'status'           => 'required|in:todo,in_progress,done',
            'priority'         => 'required|in:low,medium,high',
            'difficulty'       => 'nullable|in:beginner,intermediate,advanced',
            'progress'         => 'nullable|integer|min:0|max:100',
            'deadline'         => 'nullable|date',
            'resource_url'     => 'nullable|url',
            'tags'             => 'nullable|string',
            'estimated_hours'  => 'nullable|numeric|min:0',
            'actual_hours'     => 'nullable|numeric|min:0',
            'emoji'            => 'nullable|string|max:10',
            'cover_color'      => 'nullable|string|max:20',
            'target_sessions'  => 'nullable|integer|min:1',
        ]);

        $data['tags'] = $request->tags
            ? array_map('trim', explode(',', $request->tags))
            : [];

        if ($data['status'] === 'done') $data['progress'] = 100;

        $learning->update($data);

        return redirect()->back()->with('success', 'Skill plan updated!');
    }

    // ── UPDATE STATUS (kanban drag) ───────────────────────────────────────
    public function updateStatus(Request $request, LearningPlan $learning)
    {
        $request->validate(['status' => 'required|in:todo,in_progress,done']);

        $learning->update([
            'status'   => $request->status,
            'progress' => $request->status === 'done' ? 100 : $learning->progress,
        ]);

        return response()->json(['ok' => true]);
    }

    // ── UPDATE PROGRESS ───────────────────────────────────────────────────
    public function updateProgress(Request $request, LearningPlan $learning)
    {
        $request->validate(['progress' => 'required|integer|min:0|max:100']);

        $before = $learning->progress;
        $after  = $request->progress;

        $learning->update([
            'progress'            => $after,
            'status'              => $after >= 100 ? 'done' : ($after > 0 ? 'in_progress' : $learning->status),
            'last_activity_date'  => now(),
        ]);

        return response()->json(['ok' => true, 'progress' => $after]);
    }

    // ── LOG SESSION ───────────────────────────────────────────────────────
    public function logSession(Request $request, LearningPlan $learning)
    {
        $data = $request->validate([
            'log_date'        => 'required|date',
            'hours_spent'     => 'required|numeric|min:0.5|max:24',
            'progress_before' => 'nullable|integer|min:0|max:100',
            'progress_after'  => 'nullable|integer|min:0|max:100',
            'note'            => 'nullable|string|max:500',
            'mood'            => 'nullable|in:great,good,okay,hard',
        ]);

        $data['learning_plan_id'] = $learning->id;
        $data['progress_before']  = $data['progress_before'] ?? $learning->progress;

        LearningLog::create($data);

        // Update plan progress and hours
        $learning->update([
            'progress'           => $data['progress_after'] ?? $learning->progress,
            'actual_hours'       => ($learning->actual_hours ?? 0) + $data['hours_spent'],
            'last_activity_date' => $data['log_date'],
            'completed_sessions' => $learning->completed_sessions + 1,
        ]);

        // Update streak
        $this->updateStreak($learning);

        return response()->json(['ok' => true]);
    }

    // ── TOGGLE MILESTONE ──────────────────────────────────────────────────
    public function toggleMilestone(Request $request, LearningMilestone $milestone)
    {
        $milestone->update(['is_completed' => !$milestone->is_completed]);

        // Auto-update plan progress based on milestones
        $plan  = $milestone->plan;
        $total = $plan->milestones()->count();
        $done  = $plan->milestones()->where('is_completed', true)->count();

        if ($total > 0) {
            $progress = (int) round($done / $total * 100);
            $plan->update([
                'progress' => $progress,
                'status'   => $progress >= 100 ? 'done' : ($progress > 0 ? 'in_progress' : 'todo'),
            ]);
        }

        return response()->json(['ok' => true, 'is_completed' => $milestone->is_completed]);
    }

    // ── ADD MILESTONE ─────────────────────────────────────────────────────
    public function addMilestone(Request $request, LearningPlan $learning)
    {
        $request->validate(['title' => 'required|string|max:255']);

        $order = $learning->milestones()->max('order') + 1;
        $ms    = LearningMilestone::create([
            'learning_plan_id' => $learning->id,
            'title'            => $request->title,
            'order'            => $order,
        ]);

        return response()->json(['ok' => true, 'milestone' => $ms]);
    }

    // ── DELETE MILESTONE ──────────────────────────────────────────────────
    public function deleteMilestone(LearningMilestone $milestone)
    {
        $milestone->delete();
        return response()->json(['ok' => true]);
    }

    // ── PROMOTE TO PORTFOLIO ──────────────────────────────────────────────
    public function promoteToPortfolio(Request $request, LearningPlan $learning)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'year'        => 'nullable|integer',
            'status'      => 'required|in:draft,published',
        ]);

        $portfolio = Portfolio::create(array_merge($data, [
            'tools_used'  => $learning->tags ?? [],
            'is_featured' => false,
        ]));

        $learning->update([
            'promoted_to_portfolio' => true,
            'portfolio_id'          => $portfolio->id,
        ]);

        return response()->json([
            'ok'           => true,
            'portfolio_id' => $portfolio->id,
            'edit_url'     => route('admin.portfolio.edit', $portfolio),
        ]);
    }

    // ── DESTROY ───────────────────────────────────────────────────────────
    public function destroy(LearningPlan $learning)
    {
        $learning->delete();

        if (request()->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('admin.learning.index')
                         ->with('success', 'Skill plan deleted.');
    }

    // ── PRIVATE HELPERS ───────────────────────────────────────────────────
    private function updateStreak(LearningPlan $plan): void
    {
        $today     = Carbon::today();
        $lastDate  = $plan->last_activity_date;

        if (!$lastDate) {
            $plan->update(['streak_days' => 1]);
            return;
        }

        $diff = $lastDate->diffInDays($today);

        if ($diff === 1) {
            $plan->increment('streak_days');
        } elseif ($diff > 1) {
            $plan->update(['streak_days' => 1]);
        }
        // diff === 0 means same day, streak unchanged
    }
}