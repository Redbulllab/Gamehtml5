<?php

namespace App\Support;

use Illuminate\Support\Collection;

class SiteNavigation
{
    public const SECTIONS = ['main' => 'Menu chính', 'footer' => 'Chân trang'];

    /** Giữ nguyên tên route để Laravel tạo đúng URL cho từng ngôn ngữ. */
    private const LINKS = [
        'main' => [
            'home' => ['🏠', 'Trang chủ'],
            'games.new' => ['✨', 'Game mới'],
            'games.popular' => ['🔥', 'Chơi nhiều'],
            'leaderboards.index' => ['🏆', 'Bảng xếp hạng'],
            'blog.index' => ['📰', 'Blog'],
        ],
        'footer' => [
            'about' => ['', 'Giới thiệu'],
            'contact' => ['', 'Liên hệ'],
            'privacy' => ['', 'Chính sách bảo mật'],
            'terms' => ['', 'Điều khoản sử dụng'],
            'sitemap.page' => ['', 'Sơ đồ trang web'],
        ],
    ];

    public static function items(string $section, array $settings): Collection
    {
        $items = [];
        foreach (self::LINKS[$section] as $route => [$icon, $label]) {
            $items[str_replace('.', '-', $route)] = [
                'route' => $route, 'icon' => $icon, 'visible' => true, 'sort_order' => (count($items) + 1) * 10,
                'label_vi' => __($label, [], 'vi'), 'label_en' => __($label, [], 'en'),
            ];
        }
        foreach ($settings['navigation'][$section] ?? [] as $id => $saved) {
            $items[$id] = array_replace($items[$id] ?? [], $saved);
        }

        return collect($items)->sortBy('sort_order');
    }

    public static function links(string $section, array $settings, string $locale): Collection
    {
        return self::items($section, $settings)->where('visible', true)->map(fn (array $item) => [
            'icon' => $item['icon'],
            'label' => $item['label_'.$locale],
            'url' => isset($item['route']) ? lroute($item['route'], [], $locale) : $item['path_'.$locale],
        ]);
    }
}
