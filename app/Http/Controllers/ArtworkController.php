<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ArtworkController extends Controller
{
    /**
     * Serve a portfolio image with a permanent, server-side baked diagonal
     * repeating "KAP" watermark (cached on disk by file mtime).
     * Originals in storage/app/public/portfolio/* remain untouched for Admin.
     */
    public function show(string $token): Response
    {
        $relativePath = self::decodeToken($token);

        // Strict path guard: only allow files inside portfolio/ and block traversal
        if (
            !$relativePath ||
            str_contains($relativePath, '..') ||
            str_contains($relativePath, "\0") ||
            !str_starts_with($relativePath, 'portfolio/')
        ) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (!$disk->exists($relativePath)) {
            abort(404);
        }

        $isS3 = config('filesystems.disks.public.driver') === 's3';
        $watermarkOn = \App\Models\SiteSetting::get('protect_watermark', '1') === '1';

        // Fast-path when watermark is disabled
        if (!$watermarkOn) {
            if ($isS3) {
                return redirect()->away($disk->url($relativePath));
            }
            return response()->file($disk->path($relativePath), [
                'Cache-Control'          => 'no-cache, must-revalidate',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Disposition'    => 'inline',
            ]);
        }

        $cacheDir = $isS3
            ? sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'kap-watermarked'
            : storage_path('app/watermarked');

        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        if ($isS3) {
            $mtime = $disk->lastModified($relativePath) ?: 0;
            $sourcePath = $cacheDir . DIRECTORY_SEPARATOR . 'src_' . sha1($relativePath . '|' . $mtime);
            if (!is_file($sourcePath)) {
                @file_put_contents($sourcePath, $disk->get($relativePath));
            }
        } else {
            $sourcePath = $disk->path($relativePath);
            $mtime      = @filemtime($sourcePath) ?: 0;
        }

        $cacheKey  = sha1($relativePath . '|' . $mtime . '|KAP_V1');
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $cacheKey . '.webp';

        if (!is_file($cacheFile)) {
            $generated = $this->generateWatermarkedImage($sourcePath, $cacheFile);
            if (!$generated) {
                // Fallback to PNG cache if WebP encoding failed
                $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $cacheKey . '.png';
                if (!is_file($cacheFile)) {
                    $this->generateWatermarkedImage($sourcePath, $cacheFile, 'png');
                }
            }
        }

        $servePath = is_file($cacheFile) ? $cacheFile : $sourcePath;

        return response()->file($servePath, [
            'Cache-Control'          => 'no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition'    => 'inline',
        ]);
    }

    /**
     * Encode a relative storage path into a URL-safe token.
     */
    public static function encodeToken(string $relativePath): string
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        return rtrim(strtr(base64_encode($clean), '+/', '-_'), '=');
    }

    /**
     * Decode a URL-safe token back into a relative storage path.
     */
    public static function decodeToken(string $token): ?string
    {
        $padded = strtr($token, '-_', '+/');
        $mod = strlen($padded) % 4;
        if ($mod > 0) {
            $padded .= str_repeat('=', 4 - $mod);
        }
        $decoded = base64_decode($padded, true);
        if ($decoded === false) {
            return null;
        }
        return ltrim(str_replace('\\', '/', $decoded), '/');
    }

    /**
     * Burn a diagonal repeating "KAP" watermark directly into the image pixels.
     */
    private function generateWatermarkedImage(string $sourcePath, string $destPath, string $format = 'webp'): bool
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        $info = @getimagesize($sourcePath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return false;
        }

        [$width, $height, $type] = $info;

        $img = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG  => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            IMAGETYPE_GIF  => @imagecreatefromgif($sourcePath),
            default        => false,
        };

        if (!$img) {
            return false;
        }

        // Convert palette images to truecolor so alpha blending works cleanly
        if (!imageistruecolor($img)) {
            $true = imagecreatetruecolor($width, $height);
            imagealphablending($true, false);
            imagesavealpha($true, true);
            $transparent = imagecolorallocatealpha($true, 0, 0, 0, 127);
            imagefill($true, 0, 0, $transparent);
            imagecopy($true, $img, 0, 0, 0, 0, $width, $height);
            imagedestroy($img);
            $img = $true;
        }

        imagealphablending($img, true);
        imagesavealpha($img, true);

        $fontPath = $this->resolveFontPath();
        $minDim   = min($width, $height);

        // Dual-tone subtle watermark (soft dark shadow + crisp translucent white)
        // Readable on both light and dark artworks without ruining visual appeal
        $shadowColor = imagecolorallocatealpha($img, 20, 15, 36, 102);   // ~20% opacity dark ink
        $textColor   = imagecolorallocatealpha($img, 255, 255, 255, 92); // ~27% opacity white

        $text  = 'KAP';
        $angle = 32; // diagonal slant

        if ($fontPath && function_exists('imagettftext')) {
            $fontSize = max(14, (int) round($minDim * 0.042));
            $stepX    = max(110, (int) round($fontSize * 5.2));
            $stepY    = max(90,  (int) round($fontSize * 4.0));

            $row = 0;
            for ($y = -$height * 0.2; $y < $height * 1.25; $y += $stepY) {
                $offsetX = ($row % 2 === 1) ? (int) ($stepX / 2) : 0;
                for ($x = -$width * 0.2 + $offsetX; $x < $width * 1.25; $x += $stepX) {
                    $ix = (int) round($x);
                    $iy = (int) round($y);
                    @imagettftext($img, $fontSize, $angle, $ix + 1, $iy + 1, $shadowColor, $fontPath, $text);
                    @imagettftext($img, $fontSize, $angle, $ix, $iy, $textColor, $fontPath, $text);
                }
                $row++;
            }
        } else {
            // Fallback without TrueType font: tiled built-in GD font
            $stepX = max(90, (int) round($width / 6));
            $stepY = max(70, (int) round($height / 6));
            $row = 0;
            for ($y = 20; $y < $height; $y += $stepY) {
                $offsetX = ($row % 2 === 1) ? (int) ($stepX / 2) : 0;
                for ($x = 15 + $offsetX; $x < $width; $x += $stepX) {
                    imagestring($img, 5, $x + 1, $y + 1, $text, $shadowColor);
                    imagestring($img, 5, $x, $y, $text, $textColor);
                }
                $row++;
            }
        }

        $ok = false;
        if ($format === 'webp' && function_exists('imagewebp')) {
            $ok = @imagewebp($img, $destPath, 86);
        } else {
            $ok = @imagepng($img, $destPath, 6);
        }

        imagedestroy($img);
        return (bool) $ok && is_file($destPath);
    }

    /**
     * Find a clean bold TrueType font on Windows or Linux.
     */
    private function resolveFontPath(): ?string
    {
        $candidates = [
            public_path('fonts/watermark.ttf'),
            'C:\\Windows\\Fonts\\segoeuib.ttf',
            'C:\\Windows\\Fonts\\arialbd.ttf',
            'C:\\Windows\\Fonts\\calibrib.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ];

        foreach ($candidates as $path) {
            if ($path && is_file($path)) {
                return $path;
            }
        }

        return null;
    }
}
