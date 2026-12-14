<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Category;
use App\Models\ContactMessage;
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
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            'total_messages'  => ContactMessage::count(),
        ];

        $recentWorks = Portfolio::with('category')
            ->latest()
            ->take(6)
            ->get();

        $categoryStats = Category::withCount([
            'portfolios',
            'portfolios as published_count' => fn($q) => $q->where('status', 'published'),
        ])->orderBy('order')->get();

        $recentMessages = ContactMessage::latest()->take(3)->get();
        $settings       = SiteSetting::allKeyed();

        return view('admin.dashboard', compact('stats', 'recentWorks', 'categoryStats', 'recentMessages', 'settings'));
    }
}
