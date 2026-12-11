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
}
