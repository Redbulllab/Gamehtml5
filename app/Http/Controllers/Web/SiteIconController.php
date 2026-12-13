<?php

namespace App\Http\Controllers\Web;

use App\Support\SiteSettings;
use GdImage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteIconController
{
    public const SIZES = [
        'apple-touch-icon.png' => 180,
        'icon-192.png' => 192,
        'icon-512.png' => 512,
        'icon-maskable-192.png' => 192,
        'icon-maskable-512.png' => 512,
    ];

    public function __invoke(Request $request, string $file = 'favicon.ico'): Response
    {
        $path = SiteSettings::current()['favicon'] ?? null;
        $version = SiteSettings::iconVersion();
        // Store binary PNG and ICO bytes outside the UTF-8 database cache.
        $data = Cache::store('file')->remember("site-icon:v1:$version:$file", now()->addDay(), function () use ($path, $file) {
            $raw = $path ? Storage::disk('public')->get($path) : null;
            $info = $raw ? @getimagesizefromstring($raw) : false;
            if (!$info || $info[0] * $info[1] > 16000000) {
                return null;
            }
            $source = @imagecreatefromstring($raw);
            if (!$source) {
                return null;
            }

            $source = imagecropauto($source, IMG_CROP_TRANSPARENT) ?: $source;

            return $file === 'favicon.ico'
                ? $this->ico($source)
                : $this->png($source, self::SIZES[$file], str_contains($file, 'maskable'));
        });

        $versioned = $data !== null && $request->query('v') === $version;

        return response($data ?? file_get_contents(resource_path("images/default-icons/$file")), 200, [
            'Content-Type' => $file === 'favicon.ico' ? 'image/x-icon' : 'image/png',
            'Cache-Control' => $versioned ? 'public, max-age=86400' : 'no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function png(GdImage $source, int $size, bool $maskable = false): string
    {
        $canvas = imagecreatetruecolor($size, $size);
        if ($maskable) {
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 10, 10, 10));
        } else {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        }
        $scale = $size * ($maskable ? 0.72 : 1) / max(imagesx($source), imagesy($source));
        $width = max(1, (int) round(imagesx($source) * $scale));
        $height = max(1, (int) round(imagesy($source) * $scale));
        imagecopyresampled($canvas, $source, intdiv($size - $width, 2), intdiv($size - $height, 2),
            0, 0, $width, $height, imagesx($source), imagesy($source));

        ob_start();
        imagepng($canvas);

        return ob_get_clean();
    }

    private function ico(GdImage $source): string
    {
        // ICO directory entries point to the PNGs following the 6-byte header and 16-byte records.
        $sizes = [16, 32, 48, 64];
        $header = pack('vvv', 0, 1, count($sizes));
        $offset = 6 + 16 * count($sizes);
        $images = '';
        foreach ($sizes as $size) {
            $png = $this->png($source, $size);
            $header .= pack('CCCCvvVV', $size, $size, 0, 0, 1, 32, strlen($png), $offset);
            $images .= $png;
            $offset += strlen($png);
        }

        return $header.$images;
    }
}
