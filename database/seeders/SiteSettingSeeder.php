<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // General
            ['key' => 'name',        'value' => 'Khinanti Angelita Puteri',       'group' => 'general'],
            ['key' => 'tagline',     'value' => 'Designer & Developer',           'group' => 'general'],
            ['key' => 'bio',         'value' => "I'm a multi-disciplinary creative based in Indonesia, specializing in visual storytelling across graphic design, motion graphics, video editing, UI/UX, and web development.", 'group' => 'general'],
            ['key' => 'email',       'value' => 'khinantiangelitaputeri@gmail.com', 'group' => 'general'],
            ['key' => 'whatsapp',    'value' => '6282246584750',                  'group' => 'general'],
            ['key' => 'location',    'value' => 'Indonesia 🇮🇩',                  'group' => 'general'],
            ['key' => 'avatar_url',  'value' => null,                             'group' => 'general'],
            ['key' => 'cv_url',      'value' => null,                             'group' => 'general'],
            ['key' => 'available',   'value' => '1',                              'group' => 'general'],

            // Social
            ['key' => 'behance',     'value' => '#', 'group' => 'social'],
            ['key' => 'dribbble',    'value' => '#', 'group' => 'social'],
            ['key' => 'instagram',   'value' => '#', 'group' => 'social'],
            ['key' => 'linkedin',    'value' => '#', 'group' => 'social'],
            ['key' => 'github',      'value' => '#', 'group' => 'social'],

            // SEO
            ['key' => 'meta_title',       'value' => 'Kap.', 'group' => 'seo'],
            ['key' => 'meta_description', 'value' => 'Creative portfolio of Khinanti Angelita Puteri — Graphic Design, Motion, Video, UI/UX & Web Development.', 'group' => 'seo'],

            // Artwork Protection
            ['key' => 'protect_enabled',     'value' => '1', 'group' => 'protection'],
            ['key' => 'protect_right_click', 'value' => '1', 'group' => 'protection'],
            ['key' => 'protect_screenshot',  'value' => '1', 'group' => 'protection'],
            ['key' => 'protect_devtools',    'value' => '1', 'group' => 'protection'],
            ['key' => 'protect_watermark',   'value' => '1', 'group' => 'protection'],
        ];

        foreach ($defaults as $setting) {
            SiteSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}