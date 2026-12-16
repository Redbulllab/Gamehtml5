<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SiteSettings
{
    public static function current(): array
    {
        return once(fn () => json_decode(DB::table('site_settings')->where('id', 1)->value('settings'), true, 512, JSON_THROW_ON_ERROR));
    }

    public static function favicon(): ?string
    {
        return self::current()['favicon'] ?? null;
    }

    public static function publisherLogo(): array
    {
        return self::favicon() ? ['logo' => [
            '@type' => 'ImageObject',
            'url' => asset(self::iconPath('icons/icon-512.png')),
            'width' => 512,
            'height' => 512,
        ]] : [];
    }

    public static function iconVersion(): string
    {
        return substr(hash('sha256', self::favicon() ?? 'default'), 0, 16);
    }

    public static function iconPath(string $file): string
    {
        return '/'.$file.'?v='.self::iconVersion();
    }

    /**
     * Nội dung theo ngôn ngữ hiện tại: giá trị đã lưu ở quản trị ({key}_{locale}),
     * chưa lưu thì dùng mặc định trong lang/{locale}/website.php. :tên trong $replace được thay như __().
     */
    public static function text(string $key, array $replace = []): string
    {
        $saved = self::current()[$key.'_'.app()->getLocale()] ?? null;

        return filled($saved) ? strtr($saved, Arr::prependKeysWith($replace, ':')) : __('website.'.$key, $replace);
    }
}
