<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BrandRenameTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_renames_brand_but_keeps_addresses(): void
    {
        DB::table('pages')->insert(['key' => 'rename-check', 'body' => json_encode([
            'vi' => "Chơi trên gamehotcc.\ngamehotcc miễn phí, mail a@gamehotcc.com, https://x.test/gamehotcc",
        ])]);

        (require database_path('migrations/2026_12_29_000001_rename_brand_to_gamehot.php'))->up();

        $this->assertSame(
            "Chơi trên Gamehot.\nGamehot miễn phí, mail a@gamehotcc.com, https://x.test/gamehotcc",
            json_decode(DB::table('pages')->where('key', 'rename-check')->value('body'), true)['vi'],
        );
    }
}
