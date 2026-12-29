<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\GameVersion;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Đổi slug Critter Clash, chuyển game khỏi "casual", noindex trang mỏng */
class GrowthFoundationTest extends TestCase
{
    use RefreshDatabase;

    private const MIGRATION = 'migrations/2026_12_30_000001_growth_foundation.php';

    private function game(string $slug): Game
    {
        $game = Game::factory()->published()->create(['slug' => $slug]);
        $version = GameVersion::create(['game_id' => $game->id, 'version_number' => 1, 'disk' => 'games', 'path' => 'x', 'status' => 'ready']);
        $game->forceFill(['current_version_id' => $version->id])->save();

        return $game->fresh();
    }

    private function category(string $slug): Category
    {
        return Category::create(['slug' => $slug, 'name' => ['en' => ucfirst($slug), 'vi' => ucfirst($slug)]]);
    }

    public function test_migration_renames_slug_and_moves_only_casual_only_games(): void
    {
        [$casual, $puzzle, $action] = [$this->category('casual'), $this->category('puzzle'), $this->category('action')];
        $critter = $this->game('ws-e4eb4c78-1943-46e2-8b66-e83458e1d2ca-sv');
        $moved = $this->game('block-blast');
        $moved->categories()->attach($casual->id, ['is_primary' => true]);
        $kept = $this->game('lines98');   // đã được phân loại thêm ở quản trị => giữ nguyên
        $kept->categories()->attach([$casual->id => ['is_primary' => true], $action->id => ['is_primary' => false]]);

        (require database_path(self::MIGRATION))->up();

        $this->assertSame('critter-clash', $critter->fresh()->slug);
        $this->get('/game/ws-e4eb4c78-1943-46e2-8b66-e83458e1d2ca-sv')->assertStatus(301)->assertRedirect(url('/game/critter-clash'));
        $this->assertSame([$puzzle->id], $moved->categories()->pluck('categories.id')->all());
        $this->assertEqualsCanonicalizing([$casual->id, $action->id], $kept->categories()->pluck('categories.id')->all());
    }

    public function test_thin_horror_and_blanket_tags_are_noindex_and_not_in_sitemap(): void
    {
        $horror = $this->category('horror');
        $tag = Tag::create(['slug' => 'touch', 'name' => ['en' => 'Touch', 'vi' => 'Cảm ứng']]);
        foreach (['a-game', 'b-game', 'c-game'] as $i => $slug) {
            $game = $this->game($slug);
            $game->tags()->attach($tag->id);
            if ($i === 0) {
                $game->categories()->attach($horror->id, ['is_primary' => true]);
            }
        }

        $this->get('/category/horror')->assertOk()->assertSee('noindex, follow', false);
        $this->get('/tag/touch')->assertOk()->assertSee('noindex, follow', false);
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringNotContainsString('/category/horror<', $xml);
        $this->assertStringNotContainsString('/tag/touch<', $xml);
    }

    public function test_new_category_articles_are_imported(): void
    {
        $slugs = ['co', 'strategy', 'shooter', 'platformer', 'story'];
        array_map(fn ($slug) => $this->category($slug), $slugs);

        (require database_path('migrations/2026_12_30_000002_import_category_articles.php'))->up();

        foreach ($slugs as $slug) {
            $this->get("/category/{$slug}")->assertOk()->assertSee('"@type":"FAQPage"', false);
            $this->get("/vi/the-loai/{$slug}")->assertOk()->assertSee('"@type":"FAQPage"', false);
        }
    }
}
