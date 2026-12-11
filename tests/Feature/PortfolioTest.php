<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->category = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-dev',
            'icon' => '💻',
            'order' => 1,
        ]);
    }

    public function test_portfolio_index_can_be_rendered(): void
    {
        Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Project Alpha',
            'description' => 'Description Alpha',
            'year' => 2024,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.portfolio.index'));

        $response->assertStatus(200);
        $response->assertSee('Project Alpha');
    }

    public function test_portfolio_create_form_renders(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.portfolio.create'));

        $response->assertStatus(200);
    }

    public function test_portfolio_can_be_created(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.portfolio.store'), [
            'title' => 'New SaaS Platform',
            'category_id' => $this->category->id,
            'description' => 'A full featured SaaS project',
            'year' => 2024,
            'tools_used' => 'Laravel, Vue.js, Tailwind',
            'status' => 'published',
            'is_featured' => 1,
            'show_live_url' => 1,
            'live_url' => 'https://example.com',
        ]);

        $response->assertRedirect(route('admin.portfolio.index'));
        $this->assertDatabaseHas('portfolios', [
            'title' => 'New SaaS Platform',
            'category_id' => $this->category->id,
            'is_featured' => 1,
        ]);
    }

    public function test_portfolio_preview_show_renders(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Project Beta',
            'description' => 'Description Beta',
            'year' => 2024,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.portfolio.show', $portfolio));

        $response->assertStatus(200);
        $response->assertSee('Project Beta');
    }

    public function test_portfolio_edit_form_renders(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Project Gamma',
            'description' => 'Description Gamma',
            'year' => 2024,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.portfolio.edit', $portfolio));

        $response->assertStatus(200);
        $response->assertSee('Project Gamma');
    }

    public function test_portfolio_can_be_updated(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Original Title',
            'description' => 'Original Desc',
            'year' => 2023,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.portfolio.update', $portfolio), [
            'title' => 'Updated Title',
            'category_id' => $this->category->id,
            'description' => 'Updated Desc',
            'year' => 2024,
            'status' => 'published',
            'tools_used' => 'PHP, MySQL',
        ]);

        $response->assertRedirect(route('admin.portfolio.index'));
        $this->assertDatabaseHas('portfolios', [
            'id' => $portfolio->id,
            'title' => 'Updated Title',
            'status' => 'published',
        ]);
    }

    public function test_portfolio_can_be_deleted(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Delete Me',
            'description' => 'Desc',
            'year' => 2024,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.portfolio.destroy', $portfolio));

        $response->assertRedirect(route('admin.portfolio.index'));
        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
    }

    public function test_portfolio_bulk_upload_page_renders(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.portfolio.bulk'));

        $response->assertStatus(200);
        $response->assertSee('Bulk Upload Works');
    }

    public function test_portfolio_bulk_store_uploads_multiple_items(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.portfolio.bulk.store'), [
                'category_id' => $this->category->id,
                'year' => 2026,
                'status' => 'published',
                'tools_used' => 'Poster, Illustrator',
                'items' => [
                    [
                        'title' => 'Poster Jazz 2026',
                        'description' => '',
                        'is_featured' => '1',
                        'thumbnail' => UploadedFile::fake()->image('poster-jazz.jpg', 800, 1200),
                    ],
                    [
                        'title' => 'Packaging Matcha',
                        'description' => 'Tactile box design',
                        'thumbnail' => UploadedFile::fake()->image('matcha.png', 1000, 1000),
                    ],
                ],
            ]);

        $response->assertStatus(200)->assertJson(['ok' => true, 'count' => 2]);
        $this->assertDatabaseHas('portfolios', ['title' => 'Poster Jazz 2026', 'is_featured' => 1]);
        $this->assertDatabaseHas('portfolios', ['title' => 'Packaging Matcha', 'status' => 'published']);
    }

    public function test_portfolio_edit_can_disable_show_live_url_and_keep_empty_description(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Poster One',
            'description' => 'Initial',
            'year' => 2026,
            'status' => 'published',
            'show_live_url' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.portfolio.update', $portfolio), [
            'title' => 'Poster One Edited',
            'category_id' => $this->category->id,
            'description' => '',
            'year' => 2026,
            'status' => 'published',
            'tools_used' => 'Poster',
        ]);

        $response->assertRedirect(route('admin.portfolio.index'));
        $this->assertDatabaseHas('portfolios', [
            'id' => $portfolio->id,
            'title' => 'Poster One Edited',
            'show_live_url' => 0,
        ]);
    }

    public function test_admin_can_download_uploaded_portfolio_file(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('my-poster.png', 600, 800)->store('portfolio/thumbnails', 'public');

        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'My Awesome Poster',
            'description' => '',
            'thumbnail_url' => $path,
            'year' => 2026,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.portfolio.download', $portfolio));

        $response->assertStatus(200);
        $response->assertDownload('my-awesome-poster.png');
    }

    public function test_guest_cannot_download_portfolio_file(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Private Download Test',
            'description' => '',
            'thumbnail_url' => 'portfolio/thumbnails/sample.png',
            'year' => 2026,
            'status' => 'published',
        ]);

        $response = $this->get(route('admin.portfolio.download', $portfolio));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_bulk_carousel_mode_combines_multiple_slides_into_one_portfolio_and_downloads_zip(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.portfolio.bulk.store'), [
                'mode' => 'carousel',
                'carousel_title' => 'Whitespace Carousel',
                'carousel_description' => '3-slide IG carousel',
                'carousel_featured' => '1',
                'category_id' => $this->category->id,
                'year' => 2026,
                'status' => 'published',
                'tools_used' => 'Carousel, Figma',
                'items' => [
                    ['title' => 'Slide 1', 'thumbnail' => UploadedFile::fake()->image('Slide 1.png', 1080, 1350)],
                    ['title' => 'Slide 2', 'thumbnail' => UploadedFile::fake()->image('Slide 2.png', 1080, 1350)],
                    ['title' => 'Slide 3', 'thumbnail' => UploadedFile::fake()->image('Slide 3.png', 1080, 1350)],
                ],
            ]);

        $response->assertStatus(200)->assertJson(['ok' => true, 'count' => 1, 'slides' => 3]);

        $portfolio = Portfolio::where('title', 'Whitespace Carousel')->with('media')->firstOrFail();
        $this->assertCount(2, $portfolio->media); // Cover + 2 additional slides = 3 total
        $this->assertCount(3, $portfolio->all_slide_urls);

        // Verify admin download returns a ZIP containing all 3 slides
        $dl = $this->actingAs($this->admin)->get(route('admin.portfolio.download', $portfolio));
        $dl->assertStatus(200);
        $dl->assertDownload('whitespace-carousel-carousel.zip');
    }

    public function test_create_and_edit_portfolio_with_multiple_carousel_slides(): void
    {
        Storage::fake('public');

        $store = $this->actingAs($this->admin)->post(route('admin.portfolio.store'), [
            'title' => '3D Mockup Carousel',
            'category_id' => $this->category->id,
            'description' => 'Two-slide mockup',
            'year' => 2026,
            'status' => 'published',
            'slides' => [
                UploadedFile::fake()->image('Sabtu Slide 1.png', 1080, 1350),
                UploadedFile::fake()->image('Sabtu Slide 2.png', 1080, 1350),
            ],
        ]);

        $store->assertRedirect(route('admin.portfolio.index'));
        $portfolio = Portfolio::where('title', '3D Mockup Carousel')->with('media')->firstOrFail();
        $this->assertNotNull($portfolio->thumbnail_url);
        $this->assertCount(1, $portfolio->media); // Slide 1 = cover, Slide 2 = media

        // Edit: delete Slide 2 and add Slide 3
        $slide2Id = $portfolio->media->first()->id;
        $update = $this->actingAs($this->admin)->put(route('admin.portfolio.update', $portfolio), [
            'title' => '3D Mockup Carousel Updated',
            'category_id' => $this->category->id,
            'description' => 'Updated',
            'year' => 2026,
            'status' => 'published',
            'delete_media' => [$slide2Id],
            'slides' => [
                UploadedFile::fake()->image('Sabtu Slide 3.png', 1080, 1350),
            ],
        ]);

        $update->assertRedirect(route('admin.portfolio.index'));
        $portfolio->refresh()->load('media');
        $this->assertCount(1, $portfolio->media);
        $this->assertNotEquals($slide2Id, $portfolio->media->first()->id);
    }

    public function test_admin_can_toggle_hide_and_show_portfolio_from_public_works(): void
    {
        $portfolio = Portfolio::create([
            'category_id' => $this->category->id,
            'title' => 'Secret Client Poster',
            'description' => 'Testing hide toggle',
            'year' => 2026,
            'status' => 'published',
        ]);

        // Visible on public /portfolio initially
        $this->get(route('landing.portfolio'))->assertSee('Secret Client Poster');

        // Admin clicks Hide (1-click toggle-status)
        $hideRes = $this->actingAs($this->admin)
            ->patchJson(route('admin.portfolio.toggle-status', $portfolio));
        $hideRes->assertStatus(200)->assertJson(['ok' => true, 'status' => 'draft', 'hidden' => true]);

        // Hidden from public /portfolio and detail returns 404
        $this->get(route('landing.portfolio'))->assertDontSee('Secret Client Poster');
        $this->get(route('landing.portfolio.show', $portfolio))->assertStatus(404);

        // Admin clicks Show again
        $showRes = $this->actingAs($this->admin)
            ->patchJson(route('admin.portfolio.toggle-status', $portfolio));
        $showRes->assertStatus(200)->assertJson(['ok' => true, 'status' => 'published', 'hidden' => false]);

        // Visible again on public /portfolio
        $this->get(route('landing.portfolio'))->assertSee('Secret Client Poster');
    }
}
