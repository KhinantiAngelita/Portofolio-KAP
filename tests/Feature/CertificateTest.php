<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateTest extends TestCase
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

    public function test_certificate_index_can_be_rendered(): void
    {
        Certificate::create([
            'title' => 'Laravel Masterclass',
            'issuer' => 'Laracasts',
            'category' => 'Web Dev',
            'issued_at' => '2024-01-01',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.certificates.index'));

        $response->assertStatus(200);
        $response->assertSee('Laravel Masterclass');
    }

    public function test_certificate_can_be_created(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.certificates.store'), [
            'title' => 'Google Cloud Associate',
            'issuer' => 'Google',
            'category' => 'Cloud',
            'issued_at' => '2024-02-15',
            'credential_id' => 'GCP-987654',
            'credential_url' => 'https://google.com/cert/987654',
            'is_featured' => 1,
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.certificates.index'));
        $this->assertDatabaseHas('certificates', [
            'title' => 'Google Cloud Associate',
            'issuer' => 'Google',
            'is_featured' => 1,
        ]);
    }

    public function test_certificate_can_be_updated(): void
    {
        $cert = Certificate::create([
            'title' => 'Old Cert',
            'issuer' => 'Old Issuer',
            'category' => 'Design',
            'issued_at' => '2023-05-10',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.certificates.update', $cert), [
            'title' => 'Updated Cert',
            'issuer' => 'New Issuer',
            'category' => 'Design',
            'issued_at' => '2023-05-10',
            'is_featured' => 0,
        ]);

        $response->assertRedirect(route('admin.certificates.index'));
        $this->assertDatabaseHas('certificates', [
            'id' => $cert->id,
            'title' => 'Updated Cert',
            'issuer' => 'New Issuer',
        ]);
    }

    public function test_certificate_toggle_featured_via_ajax(): void
    {
        $cert = Certificate::create([
            'title' => 'Toggle Cert',
            'issuer' => 'Issuer',
            'category' => 'Design',
            'issued_at' => '2023-05-10',
            'is_featured' => false,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.certificates.featured', $cert));

        $response->assertStatus(200);
        $response->assertJson(['is_featured' => true]);
        $this->assertTrue($cert->fresh()->is_featured);
    }

    public function test_certificate_can_be_deleted(): void
    {
        $cert = Certificate::create([
            'title' => 'Delete Cert',
            'issuer' => 'Issuer',
            'category' => 'Design',
            'issued_at' => '2023-05-10',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.certificates.destroy', $cert));

        $response->assertRedirect(route('admin.certificates.index'));
        $this->assertDatabaseMissing('certificates', ['id' => $cert->id]);
    }
}
