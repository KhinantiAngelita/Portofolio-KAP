<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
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

    public function test_category_index_can_be_rendered(): void
    {
        Category::create(['name' => 'Branding', 'slug' => 'branding', 'order' => 1]);

        $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Branding');
    }

    public function test_category_can_be_created(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'New Category',
            'icon' => '🎨',
            'order' => 2,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => 'New Category',
            'slug' => 'new-category',
            'icon' => '🎨',
        ]);
    }

    public function test_category_can_be_updated(): void
    {
        $category = Category::create(['name' => 'Old Name', 'slug' => 'old-name', 'order' => 1]);

        $response = $this->actingAs($this->admin)->put(route('admin.categories.update', $category), [
            'name' => 'Updated Name',
            'icon' => '⚡',
            'order' => 5,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Name',
            'slug' => 'updated-name',
        ]);
    }

    public function test_category_without_portfolios_can_be_deleted(): void
    {
        $category = Category::create(['name' => 'To Delete', 'slug' => 'to-delete']);

        $response = $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_portfolios_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Has Works', 'slug' => 'has-works']);
        Portfolio::create([
            'category_id' => $category->id,
            'title' => 'Project',
            'description' => 'Test',
            'year' => 2024,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $response->assertSessionHas('error');
    }
}
