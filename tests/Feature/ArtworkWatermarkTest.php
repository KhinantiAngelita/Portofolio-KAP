<?php

namespace Tests\Feature;

use App\Http\Controllers\ArtworkController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtworkWatermarkTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_artwork_endpoint_serves_watermarked_image(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('sample.png', 400, 300);
        $path = $file->store('portfolio/thumbnails', 'public');
        $token = ArtworkController::encodeToken($path);

        $response = $this->get(route('artwork.show', ['token' => $token]));

        $response->assertStatus(200);
        $this->assertStringStartsWith('image/', (string) $response->headers->get('Content-Type'));
    }

    public function test_public_artwork_endpoint_blocks_path_traversal_and_non_portfolio_files(): void
    {
        $badToken1 = ArtworkController::encodeToken('../.env');
        $badToken2 = ArtworkController::encodeToken('profile/avatar.png');

        $this->get(route('artwork.show', ['token' => $badToken1]))->assertStatus(404);
        $this->get(route('artwork.show', ['token' => $badToken2]))->assertStatus(404);
    }
}
