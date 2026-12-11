<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::allKeyed();
        return view('admin.settings.index', compact('settings'));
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
            'cv_url'           => ['nullable', 'url'],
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

        // Save semua field lain
        $fields = [
            'name', 'tagline', 'bio', 'email', 'whatsapp', 'location',
            'cv_url', 'behance', 'dribbble', 'instagram', 'linkedin', 'github',
            'meta_title', 'meta_description',
        ];

        foreach ($fields as $field) {
            SiteSetting::set($field, $request->input($field, ''));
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