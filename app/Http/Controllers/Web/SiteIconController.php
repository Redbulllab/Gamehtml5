<?php

namespace App\Http\Controllers\Web;

use App\Services\Media\SiteIcons;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SiteIconController
{
    public function __invoke(Request $request, SiteIcons $icons, string $file = 'favicon.ico'): Response
    {
        $path = SiteSettings::favicon();
        $version = SiteSettings::iconVersion();
        // Store binary PNG and ICO bytes outside the UTF-8 database cache.
        $data = Cache::store('file')->remember("site-icon:v1:$version:$file", now()->addDay(),
            fn () => $icons->render($path, $file));

        if ($data === null) {
            return response('', 204, ['Cache-Control' => 'no-store']);
        }

        return response($data, 200, [
            'Content-Type' => $file === 'favicon.ico' ? 'image/x-icon' : 'image/png',
            'Cache-Control' => $request->query('v') === $version ? 'public, max-age=86400' : 'no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
