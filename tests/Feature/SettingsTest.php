<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_settings_page_renders_successfully(): void
    {
        SiteSetting::set('name', 'Antigravity Studio');

        $response = $this->actingAs($this->admin)->get(route('admin.settings'));

        $response->assertStatus(200);
        $response->assertSee('Antigravity Studio');
    }

    public function test_settings_can_be_saved(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'name' => 'John Creative',
            'tagline' => 'Visual storyteller',
            'bio' => 'Passionate about creative direction',
            'email' => 'john@creative.com',
            'whatsapp' => '+6281234567890',
            'location' => 'Bali, Indonesia',
            'available' => 1,
            'behance' => 'https://behance.net/john',
            'github' => 'https://github.com/john',
        ]);

        $response->assertRedirect();
        $this->assertEquals('John Creative', SiteSetting::get('name'));
        $this->assertEquals('john@creative.com', SiteSetting::get('email'));
        $this->assertEquals('1', SiteSetting::get('available'));
        $this->assertEquals('Bali, Indonesia', SiteSetting::get('location'));
    }

    public function test_hero_pegboard_pins_can_be_configured_dynamically(): void
    {
        $cat = \App\Models\Category::create(['name' => 'Graphic', 'slug' => 'graphic', 'order' => 1]);
        $p1  = \App\Models\Portfolio::create([
            'category_id' => $cat->id, 'title' => 'Hero Poster A', 'description' => 'Desc',
            'thumbnail_url' => 'portfolio/thumbnails/hero-a.jpg', 'year' => 2026, 'status' => 'published',
        ]);
        $p2  = \App\Models\Portfolio::create([
            'category_id' => $cat->id, 'title' => 'Hero Poster B', 'description' => 'Desc',
            'thumbnail_url' => 'portfolio/thumbnails/hero-b.jpg', 'year' => 2026, 'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'name'       => 'Kap.',
            'hero_pin_1' => $p2->id,
            'hero_pin_2' => $p1->id,
            'hero_pin_3' => '',
        ]);

        $response->assertRedirect();
        $this->assertEquals((string) $p2->id, SiteSetting::get('hero_pin_1'));
        $this->assertEquals((string) $p1->id, SiteSetting::get('hero_pin_2'));

        $landing = $this->get(route('landing.index'));
        $landing->assertStatus(200);
        $landing->assertSee('hero-b.jpg');
        $landing->assertSee('hero-a.jpg');
    }
}
