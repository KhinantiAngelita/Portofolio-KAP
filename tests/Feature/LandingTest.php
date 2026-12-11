<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_index_loads_successfully(): void
    {
        $category = Category::create([
            'name' => 'UI/UX Design',
            'slug' => 'ui-ux',
            'icon' => '🖥',
            'order' => 1,
        ]);

        Portfolio::create([
            'category_id' => $category->id,
            'title' => 'Awesome Mobile App',
            'description' => 'A wonderful UI/UX project',
            'year' => 2024,
            'status' => 'published',
            'is_featured' => true,
        ]);

        $response = $this->get(route('landing.index'));

        $response->assertStatus(200);
        $response->assertSee('Awesome Mobile App');
    }

    public function test_landing_about_loads_successfully(): void
    {
        SiteSetting::set('bio', 'Custom biography test');

        $response = $this->get(route('landing.about'));

        $response->assertStatus(200);
    }

    public function test_landing_portfolio_page_loads_and_lists_published_works(): void
    {
        $category = Category::create([
            'name' => 'Web Dev',
            'slug' => 'web-dev',
            'icon' => '💻',
            'order' => 1,
        ]);

        Portfolio::create([
            'category_id' => $category->id,
            'title' => 'Published Site',
            'description' => 'A public project',
            'year' => 2024,
            'status' => 'published',
        ]);

        Portfolio::create([
            'category_id' => $category->id,
            'title' => 'Draft Site',
            'description' => 'A draft project',
            'year' => 2024,
            'status' => 'draft',
        ]);

        $response = $this->get(route('landing.portfolio'));

        $response->assertStatus(200);
        $response->assertSee('Published Site');
        $response->assertDontSee('Draft Site');
    }

    public function test_landing_portfolio_detail_loads_for_published_work(): void
    {
        $category = Category::create([
            'name' => 'Graphic Design',
            'slug' => 'graphic-design',
            'icon' => '🎨',
            'order' => 1,
        ]);

        $portfolio = Portfolio::create([
            'category_id' => $category->id,
            'title' => 'Brand Identity X',
            'description' => 'A brand identity system',
            'year' => 2024,
            'status' => 'published',
        ]);

        $response = $this->get(route('landing.portfolio.show', $portfolio));

        $response->assertStatus(200);
        $response->assertSee('Brand Identity X');
    }

    public function test_landing_portfolio_detail_returns_404_for_draft(): void
    {
        $category = Category::create([
            'name' => 'Graphic Design',
            'slug' => 'graphic-design',
            'icon' => '🎨',
            'order' => 1,
        ]);

        $portfolio = Portfolio::create([
            'category_id' => $category->id,
            'title' => 'Draft Project',
            'description' => 'Secret project',
            'year' => 2024,
            'status' => 'draft',
        ]);

        $response = $this->get(route('landing.portfolio.show', $portfolio));

        $response->assertStatus(404);
    }

    public function test_landing_contact_page_loads_and_submits_message(): void
    {
        $response = $this->get(route('landing.contact'));
        $response->assertStatus(200);

        $postData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'service' => 'UI/UX Design',
            'budget' => '5–15jt',
            'message' => 'Hello, I would like to build a new website for my business.',
        ];

        $postResponse = $this->post(route('landing.contact.send'), $postData);

        $postResponse->assertRedirect(route('landing.contact'));
        $postResponse->assertSessionHas('sent', true);

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
            'status' => 'unread',
        ]);
    }
}
