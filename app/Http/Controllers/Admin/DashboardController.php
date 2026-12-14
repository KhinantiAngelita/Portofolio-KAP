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
        $stats = [
            'total'           => Portfolio::count(),
            'published'       => Portfolio::where('status', 'published')->count(),
            'featured'        => Portfolio::where('is_featured', true)->count(),
            'drafts'          => Portfolio::where('status', 'draft')->count(),
            'categories'      => Category::count(),
            'certificates'    => Certificate::count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            'total_messages'  => ContactMessage::count(),
        ];

        $recentWorks = Portfolio::with(['category'])
            ->withCount('media')
            ->latest()
            ->take(6)
            ->get();

        $categoryStats = Category::withCount([
            'portfolios',
            'portfolios as published_count' => fn($q) => $q->where('status', 'published'),
        ])->orderBy('order')->get();

        // Actionable portfolio content audit
        $contentAudit = [
            'missing_desc'  => Portfolio::where(fn($q) => $q->whereNull('description')->orWhere('description', ''))->count(),
            'missing_thumb' => Portfolio::where(fn($q) => $q->whereNull('thumbnail_url')->orWhere('thumbnail_url', ''))->count(),
            'by_year'       => Portfolio::selectRaw('year, COUNT(*) as total')
                ->whereNotNull('year')
                ->groupBy('year')
                ->orderByDesc('year')
                ->take(4)
                ->pluck('total', 'year')
                ->toArray(),
        ];

        $learningPlans = LearningPlan::withCount([
            'milestones',
            'milestones as completed_milestones_count' => fn($q) => $q->where('is_completed', true),
        ])->latest()->take(3)->get();

        $recentCertificates = Certificate::latest()->take(3)->get();
        $recentMessages     = ContactMessage::latest()->take(3)->get();
        $settings           = SiteSetting::allKeyed();

        return view('admin.dashboard', compact(
            'stats',
            'recentWorks',
            'categoryStats',
            'contentAudit',
            'learningPlans',
            'recentCertificates',
            'recentMessages',
            'settings'
        ));
    }
}
