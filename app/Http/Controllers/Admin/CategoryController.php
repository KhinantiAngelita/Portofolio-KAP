<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('portfolios')->orderBy('order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:50', 'unique:categories,name'],
            'icon'  => ['nullable', 'string', 'max:30'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'category';
        $slug = $baseSlug;
        $i = 2;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $validated['slug']  = $slug;
        $validated['order'] = $validated['order'] ?? 0;

        Category::create($validated);

        return back()->with('success', '"' . $validated['name'] . '" category added.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:50', 'unique:categories,name,' . $category->id],
            'icon'  => ['nullable', 'string', 'max:30'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'category';
        $slug = $baseSlug;
        $i = 2;
        while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $validated['slug']  = $slug;
        $validated['order'] = $validated['order'] ?? $category->order;

        $category->update($validated);

        return back()->with('success', '"' . $category->name . '" updated.');
    }

    public function destroy(Category $category)
    {
        if ($category->portfolios()->count() > 0) {
            return back()->with('error', 'Cannot delete — this category still has works. Move or delete them first.');
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', '"' . $name . '" deleted.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array'],
            'ids.*' => ['integer', 'exists:categories,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            Category::where('id', $id)->update(['order' => $index]);
        }

        return response()->json(['status' => 'ok']);
    }
}