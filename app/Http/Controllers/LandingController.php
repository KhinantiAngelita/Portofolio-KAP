<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Share $settings ke semua view public secara otomatis.
     * Dipanggil di setiap method via helper private.
     */
    private function settings(): array
    {
        return SiteSetting::allKeyed();
    }

    public function index()
    {
        $featuredWorks = Portfolio::published()->featured()->with('category')->orderBy('order')->take(6)->get();
        $visualShots   = Portfolio::published()->with(['category', 'media'])->orderBy('order')->take(12)->get();
        $categories    = Category::withCount('publishedPortfolios')->with(['publishedPortfolios' => function($q) { $q->orderBy('order'); }])->orderBy('order')->get();
        $settings      = $this->settings();

        return view('landing.index', compact('featuredWorks', 'visualShots', 'categories', 'settings'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::published()->with(['category', 'media'])->orderBy('order')->orderByDesc('year')->get();
        $categories = Category::withCount('publishedPortfolios')->orderBy('order')->get();
        $settings   = $this->settings();

        return view('landing.portfolio', compact('portfolios', 'categories', 'settings'));
    }

    public function show(Portfolio $portfolio)
    {
        if ($portfolio->status !== 'published') abort(404);

        $portfolio->load(['category', 'media']);
        $settings = $this->settings();

        $slugMap = ['graphic-design'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','web-dev'=>'webdev'];

        $prevWork = Portfolio::published()->where('id', '<', $portfolio->id)->with('category')->orderByDesc('id')->first();
        $nextWork = Portfolio::published()->where('id', '>', $portfolio->id)->with('category')->orderBy('id')->first();

        $moreWorks = Portfolio::published()->where('id', '!=', $portfolio->id)->where('category_id', $portfolio->category_id)->with('category')->orderByDesc('year')->take(3)->get();
        if ($moreWorks->count() < 3) {
            $additional = Portfolio::published()->whereNotIn('id', $moreWorks->pluck('id')->push($portfolio->id))->with('category')->orderByDesc('year')->take(3 - $moreWorks->count())->get();
            $moreWorks  = $moreWorks->concat($additional);
        }

        return view('landing.portfolio-detail', compact('portfolio', 'prevWork', 'nextWork', 'moreWorks', 'settings'));
    }

    public function about()
    {
        $totalWorks      = Portfolio::published()->count();
        $categoriesCount = Category::count();
        $certificates    = Certificate::ordered()->get();
        $settings        = $this->settings();

        return view('landing.about', compact('totalWorks', 'categoriesCount', 'certificates', 'settings'));
    }

    public function contact()
    {
        $settings = $this->settings();
        return view('landing.contact', compact('settings'));
    }

    public function sendContact(Request $request)
    {
        // Silent anti-spam honeypot: bots filling hidden field are dropped gracefully
        if ($request->filled('website_url')) {
            return redirect()->route('landing.contact')
                ->with('sent', true)
                ->with('success', 'Your message has been sent! I\'ll get back to you soon.');
        }

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email'],
            'service' => ['nullable', 'string'],
            'budget'  => ['nullable', 'string'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        // Simpan ke database
        ContactMessage::create($validated);

        return redirect()->route('landing.contact')
            ->with('sent', true)
            ->with('success', 'Your message has been sent! I\'ll get back to you soon.');
    }
}