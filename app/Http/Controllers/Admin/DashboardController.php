<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\LearningPlan;
use App\Models\SiteSetting;

class DashboardController extends Controller
{
    public function index()
    {
        // Single aggregate query for portfolio stats (replaces 4 separate COUNT round-trips)
        $pAgg = Portfolio::selectRaw(
            "COUNT(*) as total, "
            . "SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published, "
            . "SUM(CASE WHEN is_featured = true THEN 1 ELSE 0 END) as featured, "
            . "SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as drafts"
        )->first();

        // Single aggregate query for message stats (replaces 2 separate COUNT round-trips)
        $mAgg = ContactMessage::selectRaw(
            "COUNT(*) as total, "
            . "SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread"
        )->first();

        $categoryStats = Category::withCount([
            'portfolios',
            'portfolios as published_count' => fn($q) => $q->where('status', 'published'),
        ])->orderBy('order')->get();

        $stats = [
            'total'           => (int) ($pAgg->total ?? 0),
            'published'       => (int) ($pAgg->published ?? 0),
            'featured'        => (int) ($pAgg->featured ?? 0),
            'drafts'          => (int) ($pAgg->drafts ?? 0),
            'categories'      => $categoryStats->count(),
            'certificates'    => Certificate::count(),
            'unread_messages' => (int) ($mAgg->unread ?? 0),
            'total_messages'  => (int) ($mAgg->total ?? 0),
        ];

        $recentWorks = Portfolio::select(['id', 'category_id', 'title', 'description', 'thumbnail_url', 'year', 'status', 'created_at'])
            ->with(['category:id,name,icon'])
            ->latest()
            ->take(7)
            ->get();

        $learningPlans = LearningPlan::select(['id', 'title', 'created_at'])
            ->withCount([
                'milestones',
                'milestones as completed_milestones_count' => fn($q) => $q->where('is_completed', true),
            ])
            ->latest()
            ->take(3)
            ->get();

        $recentMessages = ContactMessage::select(['id', 'name', 'message', 'created_at'])
            ->latest()
            ->take(3)
            ->get();

        $settings = SiteSetting::allKeyed();

        return view('admin.dashboard', compact(
            'stats',
            'recentWorks',
            'categoryStats',
            'learningPlans',
            'recentMessages',
            'settings'
        ));
    }
}
