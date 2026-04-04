<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'description'      => ['required', 'string', 'max:1000'],
            'year'             => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'live_url'         => ['nullable', 'url'],
            'tools_used'       => ['nullable', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status'           => ['required', 'in:published,draft'],
            'is_featured'      => ['nullable'],
            'show_live_url'    => ['nullable'],
            'meta_title'       => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_url'] = $request->file('thumbnail')->store('portfolio/thumbnails', 'public');
        }

        $validated['tools_used']    = array_values(array_filter(array_map('trim', explode(',', $request->input('tools_used', '')))));
        $validated['is_featured']   = $request->boolean('is_featured');
        $validated['show_live_url'] = $request->boolean('show_live_url', true);

        Portfolio::create($validated);

        return redirect()->route('admin.portfolio.index')
            ->with('success', '"' . $validated['title'] . '" published successfully!');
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
        $categories = Category::orderBy('order')->get();
        return view('admin.portfolio.create', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:100'],
            'category_id'      => ['required', 'exists:categories,id'],
            'description'      => ['required', 'string', 'max:1000'],
            'year'             => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'live_url'         => ['nullable', 'url'],
            'tools_used'       => ['nullable', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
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

        $validated['tools_used']    = array_values(array_filter(array_map('trim', explode(',', $request->input('tools_used', '')))));
        $validated['is_featured']   = $request->boolean('is_featured');
        $validated['show_live_url'] = $request->boolean('show_live_url', true);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolio.index')
            ->with('success', '"' . $portfolio->title . '" updated successfully!');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->thumbnail_url) Storage::disk('public')->delete($portfolio->thumbnail_url);

        $title = $portfolio->title;
        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')
            ->with('success', '"' . $title . '" deleted successfully.');
    }
}