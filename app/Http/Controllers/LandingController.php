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
     * Dynamic updates propagate within 60s in the background while visitors always get instant Edge hits (24h SWR).
     */
    private function edgeView(string $view, array $data)
    {
        $response = response()->view($view, $data);
        if (app()->environment('production') || getenv('VERCEL') || getenv('VERCEL_ENV')) {
            $response->headers->set('Cache-Control', 'public, max-age=0, must-revalidate');
            $response->headers->set('CDN-Cache-Control', 'public, s-maxage=60, stale-while-revalidate=86400');
            $response->headers->set('Vercel-CDN-Cache-Control', 'public, s-maxage=60, stale-while-revalidate=86400');
        }
        return $response;
    }

    public function index()
    {
        $categories     = Category::select(['id', 'name', 'slug', 'icon', 'order'])->withCount('publishedPortfolios')->orderBy('order')->get();
        $categoriesById = $categories->keyBy('id');

        $visualShots = Portfolio::published()
            ->select(['id', 'category_id', 'work_type', 'title', 'description', 'thumbnail_url', 'live_url', 'tools_used', 'year', 'is_featured', 'show_live_url', 'order'])
            ->with(['media:id,portfolio_id,media_url,media_type,order'])
            ->orderBy('order')
            ->take(12)
            ->get()
            ->each(fn($p) => $p->setRelation('category', $categoriesById->get($p->category_id)));

        $featuredWorks = $visualShots->where('is_featured', true)->take(6)->values();
        if ($featuredWorks->isEmpty()) {
            $featuredWorks = $visualShots->take(6)->values();
        }
        $settings = $this->settings();

        // Resolve 3 dynamic Hero Pegboard Pinned Works (custom admin selection with auto-fallback)
        $pinKeys      = ['hero_pin_1', 'hero_pin_2', 'hero_pin_3'];
        $customPinIds = array_values(array_filter(array_map(fn($k) => (int) ($settings[$k] ?? 0), $pinKeys)));
        $customPins   = !empty($customPinIds)
            ? Portfolio::published()->whereIn('id', $customPinIds)->select(['id', 'title', 'thumbnail_url'])->get()->keyBy('id')
            : collect();

        $fallbackPool    = $visualShots->filter(fn($w) => !empty($w->thumbnail_url))->values();
        $heroPinnedWorks = [];
        $fallbackIdx     = 0;
        foreach ($pinKeys as $k) {
            $pid = (int) ($settings[$k] ?? 0);
            if ($pid > 0 && $customPins->has($pid) && !empty($customPins[$pid]->thumbnail_url)) {
                $heroPinnedWorks[] = $customPins[$pid];
            } else {
                $picked = $fallbackPool[$fallbackIdx] ?? null;
                $fallbackIdx++;
                if ($picked) {
                    $heroPinnedWorks[] = $picked;
                }
            }
        }

        return $this->edgeView('landing.index', compact('featuredWorks', 'visualShots', 'categories', 'settings', 'heroPinnedWorks'));
    }

    public function portfolio()
    {
        $categories     = Category::select(['id', 'name', 'slug', 'icon', 'order'])->orderBy('order')->get();
        $categoriesById = $categories->keyBy('id');

        $portfolios = Portfolio::published()
            ->select(['id', 'category_id', 'work_type', 'title', 'description', 'thumbnail_url', 'tools_used', 'year', 'is_featured', 'order'])
            ->with(['media:id,portfolio_id,media_url,media_type,order'])
            ->orderBy('order')
            ->orderByDesc('year')
            ->get()
            ->each(fn($p) => $p->setRelation('category', $categoriesById->get($p->category_id)));

        $settings = $this->settings();

        return $this->edgeView('landing.portfolio', compact('portfolios', 'categories', 'settings'));
    }

    public function show(Portfolio $portfolio)
    {
        if ($portfolio->status !== 'published') abort(404);

        $portfolio->load(['category:id,name,slug,icon', 'media:id,portfolio_id,media_url,media_type,video_embed_url,caption,order']);
        $categories = Category::select(['id', 'name', 'slug', 'order'])->orderBy('order')->get();
        $settings   = $this->settings();

        $navCols  = ['id', 'category_id', 'title', 'thumbnail_url', 'year', 'work_type'];
        $prevWork = Portfolio::published()->select($navCols)->where('id', '<', $portfolio->id)->with('category:id,name,slug')->orderByDesc('id')->first();
        $nextWork = Portfolio::published()->select($navCols)->where('id', '>', $portfolio->id)->with('category:id,name,slug')->orderBy('id')->first();

        $moreWorks = Portfolio::published()
            ->select($navCols)
            ->where('id', '!=', $portfolio->id)
            ->where('category_id', $portfolio->category_id)
            ->with('category:id,name,slug,icon')
            ->orderByDesc('year')
            ->take(3)
            ->get();

        if ($moreWorks->count() < 3) {
            $additional = Portfolio::published()
                ->select($navCols)
                ->whereNotIn('id', $moreWorks->pluck('id')->push($portfolio->id))
                ->with('category:id,name,slug,icon')
                ->orderByDesc('year')
                ->take(3 - $moreWorks->count())
                ->get();
            $moreWorks = $moreWorks->concat($additional);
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