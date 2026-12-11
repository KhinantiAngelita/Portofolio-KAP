<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    // ── Index ────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Certificate::ordered();

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title',  'like', "%{$s}%")
                  ->orWhere('issuer', 'like', "%{$s}%");
            });
        }

        $certificates = $query->get();
        $categories   = Certificate::allCategories();
        $total        = Certificate::count();
        $featured     = Certificate::featured()->count();

        return view('admin.certificates.index', compact(
            'certificates', 'categories', 'total', 'featured'
        ));
    }

    // ── Store ────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'issuer'         => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'credential_id'  => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:500',
            'thumbnail'      => 'nullable|image|max:15360',   // 3 MB
            'issued_at'      => 'required|date',
            'expired_at'     => 'nullable|date|after:issued_at',
            'description'    => 'nullable|string|max:1000',
            'is_featured'    => 'nullable|boolean',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')
                ->store('certificates', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order']  = $data['sort_order'] ?? 0;

        Certificate::create($data);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Certificate added successfully.');
    }

    // ── Update ───────────────────────────────────────────────
    public function update(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'issuer'         => 'required|string|max:255',
            'category'       => 'required|string|max:100',
            'credential_id'  => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:500',
            'thumbnail'      => 'nullable|image|max:15360',
            'issued_at'      => 'required|date',
            'expired_at'     => 'nullable|date|after:issued_at',
            'description'    => 'nullable|string|max:1000',
            'is_featured'    => 'nullable|boolean',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($certificate->thumbnail) {
                Storage::disk('public')->delete($certificate->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')
                ->store('certificates', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order']  = $data['sort_order'] ?? $certificate->sort_order ?? 0;

        $certificate->update($data);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Certificate updated successfully.');
    }

    // ── Destroy ──────────────────────────────────────────────
    public function destroy(Certificate $certificate)
    {
        if ($certificate->thumbnail) {
            Storage::disk('public')->delete($certificate->thumbnail);
        }
        $certificate->delete();

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Certificate deleted.');
    }

    // ── Toggle Featured (AJAX) ───────────────────────────────
    public function toggleFeatured(Certificate $certificate)
    {
        $certificate->update(['is_featured' => !$certificate->is_featured]);

        return response()->json(['is_featured' => $certificate->is_featured]);
    }
}