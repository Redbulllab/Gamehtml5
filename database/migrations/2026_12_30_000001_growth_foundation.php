<?php

use App\Support\CatalogCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 1) Critter Clash còn slug mã máy => critter-clash (slug cũ 301).
 * 2) "Giải trí nhẹ" đang chứa gần nửa kho: chuyển các game rõ thể loại về đúng chỗ.
 *    Chỉ đụng game đang CHỈ thuộc casual => không ghi đè phân loại đã sửa ở quản trị.
 */
return new class extends Migration
{
    private const OLD_SLUG = 'ws-e4eb4c78-1943-46e2-8b66-e83458e1d2ca-sv';

    private const MOVES = [
        'puzzle' => 'unscrew-bolts-3d unbolt-screw-51 unbolt-escape-jam hammer-screw-jam nuts-and-bolts-2 block-blast block-blast-master block-gem-clear pixel-block-clear chamber-block-clear car-unblock-rush car-klotski-3d car-color-jam parking-jam-hero escape-parking-jam paper-maze-klotski classic-sokoban-box pipe-twist-flow water-pipe-bath number-link-2248 onet-fish spot-diff-92 meme-spot-diff meme-spot-diff-3x one-stroke-dots pull-pin-rescue pin-rescue mermaid-pin-rescue rope-untangle-3d knit-yarn-unravel kitty-block-jam piggy-escape-jam arrow-out-3d arrow-pop-clear tetris-classic-pro tetris-blast-boom tetris-desktop-pro sand-tetris lines98 bubble-ball-pop panda-bubble-pop fruit-bubble-pop bubble-hex-dragon crazy-ball-bubble3d happy-glass-draw happy-filled-glass',
        'shooter' => 'mr-bullet gun-duel',
        'racing' => 'motorcycle-road motorcycle-road-2 motorcycle-road-3 motorcycle-road-4 motorcycle-road-5 stickman-bike synth-drift',
        'sports' => 'pool-2pg ping-pong-2pg golfing hoop-dunk-master bear-boxing-champ',
        'arcade' => 'pinball-rush deluxe-arcade-pinball space-pinball-neon thumb-pinball-pop classic-hit-brick king-brick-breaker journey-brick-breaker arkanoid-blocks pinball-bricks-2999 whack-a-mole-2d flappy-bingle',
        'platformer' => 'dreadhead-parkour parkour-runner parkour-heroes',
    ];

    public function up(): void
    {
        $game = DB::table('games')->where('slug', self::OLD_SLUG)->first(['id', 'search_text']);
        if ($game && ! DB::table('games')->where('slug', 'critter-clash')->exists()) {
            DB::table('games')->where('id', $game->id)->update([
                'slug' => 'critter-clash',
                'search_text' => str_replace(str_replace('-', ' ', self::OLD_SLUG), 'critter clash', (string) $game->search_text),
            ]);
            DB::table('game_slug_redirects')->updateOrInsert(['old_slug' => self::OLD_SLUG], ['game_id' => $game->id]);
        }

        $casual = DB::table('categories')->where('slug', 'casual')->value('id');
        foreach (self::MOVES as $category => $slugs) {
            $target = DB::table('categories')->where('slug', $category)->value('id');
            if (! $casual || ! $target) {
                continue;
            }
            foreach (DB::table('games')->whereIn('slug', explode(' ', $slugs))->pluck('id') as $id) {
                if (DB::table('category_game')->where('game_id', $id)->pluck('category_id')->all() === [$casual]) {
                    DB::table('category_game')->where('game_id', $id)->update(['category_id' => $target, 'is_primary' => true]);
                }
            }
        }

        CatalogCache::flush();
    }
};
