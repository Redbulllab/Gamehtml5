<?php

namespace App\Http\Middleware;

use App\Support\Localization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

/**
 * Một địa chỉ duy nhất cho mỗi trang (tránh trùng lặp trên Google):
 * http://, www. và /index.php => 301 về APP_URL. Chỉ xét tên miền chính và www (không đụng games.*, localhost).
 */
class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $root = rtrim(config('app.url'), '/');
        if ($request->isSecure()) {
            $root = preg_replace('#^http:#', 'https:', $root); // không bao giờ hạ https -> http
        }
        $host = parse_url($root, PHP_URL_HOST);
        $uri = $request->getRequestUri();
        $path = preg_replace('#^/index\.php(?=[/?]|$)#', '', $uri);

        // Chỉ bỏ tham số mặc định trên các trang công khai dùng tham số đó.
        $remove = match (Localization::baseName($request->route()?->getName())) {
            'games.new', 'games.popular', 'categories.show', 'tags.show' => $request->query('page') === '1' ? 'page' : null,
            'leaderboards.show' => $request->query('period') === 'week' ? 'period' : null,
            default => null,
        };
        if ($remove !== null) {
            $query = Arr::query(Arr::except($request->query(), $remove));
            $path = explode('?', $path, 2)[0].($query === '' ? '' : '?'.$query);
        }

        if ($request->isMethodSafe() && in_array($request->getHost(), [$host, 'www.'.$host], true)
            && ($request->getSchemeAndHttpHost() !== $root || $path !== $uri)) {
            return redirect()->to($root.'/'.ltrim($path, '/'), 301);
        }

        return $next($request);
    }
}
