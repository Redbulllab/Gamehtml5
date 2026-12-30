<?php

use App\Models\Game;
use App\Support\CatalogCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Sửa vài câu mô tả/hướng dẫn sai so với mã nguồn game và các tên game tiếng Việt dịch máy.
 * Chỉ thay đúng chỗ sai, giữ nguyên phần admin đã sửa tay.
 */
return new class extends Migration
{
    /** [thư mục game, cột, ngôn ngữ, câu sai, câu đúng] */
    private const FIXES = [
        ['bubble-bath-pop', 'description', 'vi', 'Nhắm vào cụm thấp nhất trước', 'Nhắm vào cụm cao nhất trước'],
        ['bubble-bath-pop', 'description', 'en', 'Aim at the lowest cluster first', 'Aim at the highest cluster first'],
        ['mermaid-pin-rescue', 'description', 'vi', 'Mười chuyến lặn, từ', 'Hai mươi chuyến lặn chia trong mười chương, từ'],
        ['mermaid-pin-rescue', 'description', 'en', 'Ten dives, from', 'Twenty dives across ten chapters, from'],
        ['moto-trap', 'description', 'vi', 'game xe máy nhìn ngang trong hẻm núi', 'game xe máy trong hẻm núi với góc nhìn từ phía sau'],
        ['moto-trap', 'description', 'en', 'is a side-view canyon motorbike game', 'is a behind-the-bike canyon motorbike game'],
        ['drive-mad', 'instructions', 'vi', 'mũi tên xuống để phanh;', 'mũi tên trái để phanh (mũi tên xuống cũng phanh khi xe đang chạm đất);'],
        ['drive-mad', 'instructions', 'en', 'Down arrow to brake;', 'Left arrow to brake (Down also brakes on the ground);'],
    ];

    /** slug => [tên tiếng Việt sai, tên đúng] */
    private const NAMES = [
        'bear-dash-runner' => ['Á hậu gấu Dash', 'Gấu chạy nước rút'],
        'gold-miner' => ['Công cụ khai thác vàng cổ điển', 'Đào vàng cổ điển'],
        'hoop-dunk-master' => ['Bậc thầy nhảy cầu', 'Bậc thầy úp rổ'],
        'lazy-cat-runner' => ['Á hậu mèo lười', 'Mèo lười chạy đua'],
        'memory-cards-2pg' => ['Thẻ nhớ 2 trang', 'Lật thẻ nhớ 2 người'],
        'parkour-runner' => ['Á hậu Parkour', 'Chạy Parkour'],
        'ping-pong-2pg' => ['Ping Pong 2pg', 'Bóng bàn 2 người'],
        'pool-2pg' => ['Bể bơi 2pg', 'Bi-a 2 người'],
        'sausage-runner-2d' => ['Á hậu xúc xích', 'Xúc xích chạy đua'],
        'sky-runner' => ['Á hậu bầu trời', 'Chạy trên trời'],
    ];

    public function up(): void
    {
        // Lưu qua model để search_text (tìm kiếm) và IndexNow cập nhật theo tên mới
        foreach (self::NAMES as $slug => [$wrong, $right]) {
            $game = Game::query()->where('slug', $slug)->first();
            if (! $game || $game->getTranslation('name', 'vi', false) !== $wrong) {
                continue;
            }
            foreach (['name', 'description', 'instructions', 'meta_title', 'meta_description'] as $field) {
                $text = (string) $game->getTranslation($field, 'vi', false);
                if (str_contains($text, $wrong)) {
                    $game->setTranslation($field, 'vi', str_replace($wrong, $right, $text));
                }
            }
            $game->save();
        }

        foreach (self::FIXES as [$folder, $field, $locale, $wrong, $right]) {
            $id = DB::table('game_slug_redirects')->where('old_slug', "og-{$folder}")->value('game_id')
                ?? DB::table('games')->where('slug', $folder)->value('id');
            if (! $id) {
                continue;
            }
            $texts = (array) json_decode((string) DB::table('games')->where('id', $id)->value($field), true);
            if (! str_contains($texts[$locale] ?? '', $wrong)) {
                continue;
            }
            $texts[$locale] = str_replace($wrong, $right, $texts[$locale]);
            DB::table('games')->where('id', $id)->update([$field => json_encode($texts, JSON_UNESCAPED_UNICODE)]);
        }
        CatalogCache::flush();
    }
};
