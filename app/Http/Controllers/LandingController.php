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

    /**
     * Attach Vercel Edge CDN stale-while-revalidate caching to public read-only pages.
     * Dynamic updates propagate within 60s while visitors get ~50ms Edge responses.
     */
    private function edgeView(string $view, array $data)
    {
        $response = response()->view($view, $data);
        if (app()->environment('production') || getenv('VERCEL') || getenv('VERCEL_ENV')) {
            $response->headers->set('Cache-Control', 'public, max-age=0, must-revalidate');
            $response->headers->set('CDN-Cache-Control', 'public, s-maxage=60, stale-while-revalidate=600');
            $response->headers->set('Vercel-CDN-Cache-Control', 'public, s-maxage=60, stale-while-revalidate=600');
        }
        return $response;
    }

    public function index()
    {
        $visualShots   = Portfolio::published()->with(['category', 'media'])->orderBy('order')->take(12)->get();
        $featuredWorks = $visualShots->where('is_featured', true)->take(6)->values();
        if ($featuredWorks->isEmpty()) {
            $featuredWorks = $visualShots->take(6)->values();
        }
        $categories    = Category::withCount('publishedPortfolios')->orderBy('order')->get();
        $settings      = $this->settings();

        return $this->edgeView('landing.index', compact('featuredWorks', 'visualShots', 'categories', 'settings'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::published()->with(['category', 'media'])->orderBy('order')->orderByDesc('year')->get();
        $categories = Category::withCount('publishedPortfolios')->orderBy('order')->get();
        $settings   = $this->settings();

        return $this->edgeView('landing.portfolio', compact('portfolios', 'categories', 'settings'));
    }

    public function show(Portfolio $portfolio)
    {
        if ($portfolio->status !== 'published') abort(404);

        $portfolio->load(['category', 'media']);
        $categories = Category::orderBy('order')->get();
        $settings   = $this->settings();

        $slugMap = ['graphic-design'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','web-dev'=>'webdev'];

        $prevWork = Portfolio::published()->where('id', '<', $portfolio->id)->with('category')->orderByDesc('id')->first();
        $nextWork = Portfolio::published()->where('id', '>', $portfolio->id)->with('category')->orderBy('id')->first();

        $moreWorks = Portfolio::published()->where('id', '!=', $portfolio->id)->where('category_id', $portfolio->category_id)->with('category')->orderByDesc('year')->take(3)->get();
        if ($moreWorks->count() < 3) {
            $additional = Portfolio::published()->whereNotIn('id', $moreWorks->pluck('id')->push($portfolio->id))->with('category')->orderByDesc('year')->take(3 - $moreWorks->count())->get();
            $moreWorks  = $moreWorks->concat($additional);
        }

        return $this->edgeView('landing.portfolio-detail', compact('portfolio', 'prevWork', 'nextWork', 'moreWorks', 'categories', 'settings'));
    }

    public function about()
    {
        $totalWorks      = Portfolio::published()->count();
        $categories      = Category::orderBy('order')->get();
        $categoriesCount = $categories->count();
        $certificates    = Certificate::ordered()->get();
        $settings        = $this->settings();

        return $this->edgeView('landing.about', compact('totalWorks', 'categories', 'categoriesCount', 'certificates', 'settings'));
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