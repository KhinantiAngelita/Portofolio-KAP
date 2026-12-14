<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings   = SiteSetting::allKeyed();
        $portfolios = Portfolio::published()
            ->whereNotNull('thumbnail_url')
            ->where('thumbnail_url', '!=', '')
            ->select(['id', 'title', 'thumbnail_url', 'year', 'work_type'])
            ->orderBy('order')
            ->orderByDesc('year')
            ->get();

        return view('admin.settings.index', compact('settings', 'portfolios'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'tagline'          => ['nullable', 'string', 'max:100'],
            'bio'              => ['nullable', 'string', 'max:1000'],
            'email'            => ['nullable', 'email'],
            'whatsapp'         => ['nullable', 'string', 'max:20'],
            'location'         => ['nullable', 'string', 'max:100'],
            'available'        => ['nullable', 'boolean'],
            'cv_url'           => ['nullable', 'string', 'max:500'],
            'cv_file'          => ['nullable', 'file', 'mimes:pdf', 'max:4096'],
            'behance'          => ['nullable', 'string', 'max:255'],
            'dribbble'         => ['nullable', 'string', 'max:255'],
            'instagram'        => ['nullable', 'string', 'max:255'],
            'linkedin'         => ['nullable', 'string', 'max:255'],
            'github'           => ['nullable', 'string', 'max:255'],
            'meta_title'          => ['nullable', 'string', 'max:60'],
            'meta_description'    => ['nullable', 'string', 'max:160'],
            'avatar'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'protect_enabled'     => ['nullable', 'boolean'],
            'protect_right_click' => ['nullable', 'boolean'],
            'protect_screenshot'  => ['nullable', 'boolean'],
            'protect_devtools'    => ['nullable', 'boolean'],
            'protect_watermark'   => ['nullable', 'boolean'],
            'hero_pin_1'          => ['nullable', 'integer', 'exists:portfolios,id'],
            'hero_pin_2'          => ['nullable', 'integer', 'exists:portfolios,id'],
            'hero_pin_3'          => ['nullable', 'integer', 'exists:portfolios,id'],
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama
            $oldAvatar = SiteSetting::get('avatar_url');
            if ($oldAvatar && !str_starts_with($oldAvatar, 'http')) {
                Storage::disk('public')->delete($oldAvatar);
            }
            $path = $request->file('avatar')->store('profile', 'public');
            SiteSetting::set('avatar_url', $path);
        }

        // Handle direct PDF CV upload (stores to Supabase S3 on Vercel / local disk on Laragon)
        if ($request->hasFile('cv_file')) {
            $oldCv = SiteSetting::get('cv_url');
            if ($oldCv && !str_starts_with($oldCv, 'http')) {
                Storage::disk('public')->delete($oldCv);
            }
            $cvPath = $request->file('cv_file')->store('profile', 'public');
            SiteSetting::set('cv_url', $cvPath);
        } elseif ($request->boolean('remove_cv')) {
            $oldCv = SiteSetting::get('cv_url');
            if ($oldCv && !str_starts_with($oldCv, 'http')) {
                Storage::disk('public')->delete($oldCv);
            }
            SiteSetting::set('cv_url', '');
        }

        // Save semua field lain
        $fields = [
            'name', 'tagline', 'bio', 'email', 'whatsapp', 'location',
            'behance', 'dribbble', 'instagram', 'linkedin', 'github',
            'meta_title', 'meta_description',
            'hero_pin_1', 'hero_pin_2', 'hero_pin_3',
        ];

        foreach ($fields as $field) {
            SiteSetting::set($field, $request->input($field, ''));
        }

        if (!$request->hasFile('cv_file') && !$request->boolean('remove_cv')) {
            SiteSetting::set('cv_url', $request->input('cv_url', ''));
        }

        SiteSetting::set('available', $request->boolean('available') ? '1' : '0');

        // Save Artwork & Anti-Screenshot Protection toggles
        foreach (['protect_enabled', 'protect_right_click', 'protect_screenshot', 'protect_devtools', 'protect_watermark'] as $pKey) {
            SiteSetting::set($pKey, $request->boolean($pKey) ? '1' : '0');
        }

        return back()->with('success', 'Settings saved successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
}