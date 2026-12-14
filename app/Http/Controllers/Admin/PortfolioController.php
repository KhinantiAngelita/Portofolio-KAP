<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioMedia;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = Portfolio::with('category')->latest();

        if ($request->filled('category')) $query->where('category_id', $request->category);
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('search'))   $query->where('title', 'like', '%' . $request->search . '%');

        $portfolios = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('order')->get();

        return view('admin.portfolio.index', compact('portfolios', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.portfolio.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:100'],
            'category_id'      => ['required', 'exists:categories,id'],
            'work_type'        => ['nullable', 'string', 'max:50'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'year'             => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 5)],
            'live_url'         => ['nullable', 'url'],
            'tools_used'       => ['nullable', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'slides'           => ['nullable', 'array', 'max:30'],
            'slides.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'status'           => ['required', 'in:published,draft'],
            'is_featured'      => ['nullable'],
            'show_live_url'    => ['nullable'],
            'meta_title'       => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ]);

        $slideFiles = $request->file('slides', []);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_url'] = $request->file('thumbnail')->store('portfolio/thumbnails', 'public');
        } elseif (!empty($slideFiles)) {
            $firstSlide = array_shift($slideFiles);
            $validated['thumbnail_url'] = $firstSlide->store('portfolio/thumbnails', 'public');
        }

        $validated['description']   = $validated['description'] ?? '';
        $validated['tools_used']    = array_values(array_filter(array_map('trim', explode(',', (string) ($request->input('tools_used') ?? '')))));
        $validated['is_featured']   = $request->boolean('is_featured');
        $validated['show_live_url'] = $request->boolean('show_live_url');
        unset($validated['slides'], $validated['thumbnail']);

        $portfolio = Portfolio::create($validated);

        foreach ($slideFiles as $idx => $file) {
            $path = $file->store('portfolio/slides', 'public');
            PortfolioMedia::create([
                'portfolio_id' => $portfolio->id,
                'media_url'    => $path,
                'media_type'   => 'image',
                'order'        => $idx + 1,
            ]);
        }

        $actionMsg = $validated['status'] === 'draft' ? 'saved as draft!' : 'published successfully!';
        return redirect()->route('admin.portfolio.index')
            ->with('success', '"' . $validated['title'] . '" ' . $actionMsg);
    }

    /**
     * Admin preview — shows single portfolio item detail in admin context.
     */
    public function show(Portfolio $portfolio)
    {
        $portfolio->load(['category', 'media']);
        return view('admin.portfolio.show', compact('portfolio'));
    }

    public function edit(Portfolio $portfolio)
    {
        $portfolio->load('media');
        $categories = Category::orderBy('order')->get();
        return view('admin.portfolio.create', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:100'],
            'category_id'      => ['required', 'exists:categories,id'],
            'work_type'        => ['nullable', 'string', 'max:50'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'year'             => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 5)],
            'live_url'         => ['nullable', 'url'],
            'tools_used'       => ['nullable', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'slides'           => ['nullable', 'array', 'max:30'],
            'slides.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'delete_media'     => ['nullable', 'array'],
            'delete_media.*'   => ['integer'],
            'status'           => ['required', 'in:published,draft'],
            'is_featured'      => ['nullable'],
            'show_live_url'    => ['nullable'],
            'meta_title'       => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail_url) Storage::disk('public')->delete($portfolio->thumbnail_url);
            $validated['thumbnail_url'] = $request->file('thumbnail')->store('portfolio/thumbnails', 'public');
        }

        // Delete checked carousel slides
        $deleteIds = $request->input('delete_media', []);
        if (!empty($deleteIds)) {
            $toDelete = $portfolio->media()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $m) {
                if ($m->media_type === 'image' && $m->media_url) {
                    Storage::disk('public')->delete($m->media_url);
                }
                $m->delete();
            }
        }

        // Append newly uploaded carousel slides
        $slideFiles = $request->file('slides', []);
        if (!empty($slideFiles)) {
            $nextOrder = ((int) $portfolio->media()->max('order')) + 1;
            foreach ($slideFiles as $file) {
                $path = $file->store('portfolio/slides', 'public');
                PortfolioMedia::create([
                    'portfolio_id' => $portfolio->id,
                    'media_url'    => $path,
                    'media_type'   => 'image',
                    'order'        => $nextOrder++,
                ]);
            }
        }

        $validated['description']   = $validated['description'] ?? '';
        $validated['tools_used']    = array_values(array_filter(array_map('trim', explode(',', (string) ($request->input('tools_used') ?? '')))));
        $validated['is_featured']   = $request->boolean('is_featured');
        $validated['show_live_url'] = $request->boolean('show_live_url');
        unset($validated['slides'], $validated['thumbnail'], $validated['delete_media']);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolio.index')
            ->with('success', '"' . $portfolio->title . '" updated successfully!');
    }

    /**
     * Bulk upload page — upload many graphic design / portfolio images at once.
     */
    public function bulk()
    {
        $categories = Category::orderBy('order')->get();
        $defaultCategory = $categories->first(fn ($c) => str_contains($c->slug, 'graphic') || str_contains(strtolower($c->name), 'graphic'))
            ?? $categories->first();

        return view('admin.portfolio.bulk', compact('categories', 'defaultCategory'));
    }

    /**
     * Store multiple portfolio items at once (supports JSON/AJAX progress or standard form POST).
     */
    public function bulkStore(Request $request)
    {
        $mode = $request->input('mode', 'individual');

        $validated = $request->validate([
            'mode'                 => ['nullable', 'in:individual,carousel'],
            'carousel_title'       => [$mode === 'carousel' ? 'required' : 'nullable', 'string', 'max:100'],
            'carousel_description' => ['nullable', 'string', 'max:1000'],
            'carousel_featured'    => ['nullable'],
            'category_id'          => ['required', 'exists:categories,id'],
            'work_type'            => ['nullable', 'string', 'max:50'],
            'year'                 => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 5)],
            'status'               => ['required', 'in:published,draft'],
            'tools_used'           => ['nullable', 'string'],
            'items'                => ['required', 'array', 'min:1', 'max:50'],
            'items.*.title'        => [$mode === 'carousel' ? 'nullable' : 'required', 'string', 'max:100'],
            'items.*.description'  => ['nullable', 'string', 'max:1000'],
            'items.*.is_featured'  => ['nullable'],
            'items.*.thumbnail'    => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ]);

        $tools = array_values(array_filter(array_map('trim', explode(',', (string) ($request->input('tools_used') ?? '')))));

        // ── CAROUSEL MODE: Multiple images -> 1 Portfolio + portfolio_media slides ──
        if ($mode === 'carousel') {
            $files = [];
            foreach ($request->input('items', []) as $idx => $item) {
                $file = $request->file("items.{$idx}.thumbnail");
                if ($file) $files[] = ['file' => $file, 'caption' => trim((string) ($item['title'] ?? ''))];
            }

            if (empty($files)) {
                return response()->json(['message' => 'Minimal 1 slide diperlukan.'], 422);
            }

            $cover = array_shift($files);
            $coverPath = $cover['file']->store('portfolio/thumbnails', 'public');

            $portfolio = Portfolio::create([
                'category_id'   => $validated['category_id'],
                'work_type'     => filled($validated['work_type'] ?? null) ? trim($validated['work_type']) : 'Carousel',
                'title'         => trim((string) $validated['carousel_title']),
                'description'   => trim((string) ($validated['carousel_description'] ?? '')),
                'thumbnail_url' => $coverPath,
                'tools_used'    => $tools,
                'year'          => (int) $validated['year'],
                'status'        => $validated['status'],
                'is_featured'   => $request->boolean('carousel_featured'),
                'show_live_url' => false,
            ]);

            foreach ($files as $idx => $slide) {
                $slidePath = $slide['file']->store('portfolio/slides', 'public');
                PortfolioMedia::create([
                    'portfolio_id' => $portfolio->id,
                    'media_url'    => $slidePath,
                    'media_type'   => 'image',
                    'caption'      => $slide['caption'] ?: null,
                    'order'        => $idx + 1,
                ]);
            }

            $totalSlides = count($files) + 1;
            $msg = "Carousel \"{$portfolio->title}\" ({$totalSlides} slides) berhasil diupload!";

            if ($request->expectsJson()) {
                return response()->json([
                    'ok'           => true,
                    'count'        => 1,
                    'slides'       => $totalSlides,
                    'portfolio_id' => $portfolio->id,
                    'redirect'     => route('admin.portfolio.index'),
                    'message'      => $msg,
                ]);
            }

            return redirect()->route('admin.portfolio.index')->with('success', $msg);
        }

        // ── INDIVIDUAL MODE: Each image -> separate Portfolio ──
        $created = [];

        foreach ($request->input('items', []) as $idx => $item) {
            $file = $request->file("items.{$idx}.thumbnail");
            if (!$file) continue;

            $path = $file->store('portfolio/thumbnails', 'public');
            $title = trim((string) ($item['title'] ?? 'Untitled Work'));

            $portfolio = Portfolio::create([
                'category_id'   => $validated['category_id'],
                'work_type'     => filled($validated['work_type'] ?? null) ? trim($validated['work_type']) : null,
                'title'         => mb_substr($title, 0, 100),
                'description'   => trim((string) ($item['description'] ?? '')),
                'thumbnail_url' => $path,
                'tools_used'    => $tools,
                'year'          => (int) $validated['year'],
                'status'        => $validated['status'],
                'is_featured'   => !empty($item['is_featured']),
                'show_live_url' => false,
            ]);

            $created[] = $portfolio->id;
        }

        $count = count($created);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'       => true,
                'count'    => $count,
                'redirect' => route('admin.portfolio.index'),
                'message'  => "{$count} works uploaded successfully!",
            ]);
        }

        return redirect()->route('admin.portfolio.index')
            ->with('success', "{$count} works uploaded successfully!");
    }

    /**
     * Admin-only download of the uploaded portfolio file(s).
     * Single image -> downloads image directly.
     * Carousel (multiple slides) -> downloads a clean .zip containing all slides in order!
     */
    public function download(Portfolio $portfolio)
    {
        $portfolio->load('media');
        $paths = [];

        if ($portfolio->thumbnail_url && Storage::disk('public')->exists($portfolio->thumbnail_url)) {
            $paths[] = $portfolio->thumbnail_url;
        }
        foreach ($portfolio->media as $m) {
            if ($m->media_type === 'image' && $m->media_url && Storage::disk('public')->exists($m->media_url)) {
                $paths[] = $m->media_url;
            }
        }

        if (empty($paths)) {
            return back()->with('error', 'File tidak ditemukan di storage.');
        }

        $slug = Str::slug($portfolio->title) ?: 'portfolio-' . $portfolio->id;

        // Multi-slide Carousel -> ZIP all slides
        if (count($paths) > 1 && class_exists(ZipArchive::class)) {
            $tmpZip = tempnam(sys_get_temp_dir(), 'kap_zip_') . '.zip';
            $zip = new ZipArchive();
            if ($zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                foreach ($paths as $i => $relPath) {
                    $ext = pathinfo($relPath, PATHINFO_EXTENSION) ?: 'png';
                    $entryName = sprintf('%02d-%s.%s', $i + 1, $slug, $ext);
                    $content = Storage::disk('public')->get($relPath);
                    if ($content !== null) {
                        $zip->addFromString($entryName, $content);
                    }
                }
                $zip->close();
                return response()->download($tmpZip, $slug . '-carousel.zip')->deleteFileAfterSend(true);
            }
        }

        $first = $paths[0];
        $ext   = pathinfo($first, PATHINFO_EXTENSION) ?: 'png';

        return Storage::disk('public')->download($first, $slug . '.' . $ext);
    }

    /**
     * Quick 1-click Hide / Show toggle (published <-> draft) from Admin panel.
     */
    public function toggleStatus(Request $request, Portfolio $portfolio)
    {
        $newStatus = $portfolio->status === 'published' ? 'draft' : 'published';
        $portfolio->update(['status' => $newStatus]);

        $msg = $newStatus === 'draft'
            ? '"' . $portfolio->title . '" disembunyikan dari halaman Works.'
            : '"' . $portfolio->title . '" ditampilkan kembali di halaman Works.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'status'  => $newStatus,
                'hidden'  => $newStatus !== 'published',
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Save Drag & Drop order of portfolio works from Admin Grid.
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['integer', 'exists:portfolios,id'],
        ]);

        foreach ($validated['order'] as $idx => $id) {
            Portfolio::where('id', $id)->update(['order' => $idx + 1]);
        }

        return response()->json(['ok' => true]);
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->thumbnail_url) Storage::disk('public')->delete($portfolio->thumbnail_url);

        foreach ($portfolio->media as $media) {
            if ($media->media_type === 'image' && $media->media_url) {
                Storage::disk('public')->delete($media->media_url);
            }
        }

        $title = $portfolio->title;
        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')
            ->with('success', '"' . $title . '" deleted successfully.');
    }
}