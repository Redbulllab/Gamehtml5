<?php

use App\Models\Category;
use App\Support\CatalogCache;
use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Bài giới thiệu + FAQ cho danh mục còn trống (co, strategy, shooter, platformer, story). Danh mục đã có bài thì giữ nguyên. */
return new class extends Migration
{
    public function up(): void
    {
        if (Category::exists()) {
            (new ContentSeeder)->categories();
            $this->fixOldSlugs();
            CatalogCache::flush();
        }
    }

    /** Bài cũ còn link category:board / category:shooting (slug thật: co, shooter) => hiện thành chữ thường */
    private function fixOldSlugs(): void
    {
        $map = ['(category:board)' => '(category:co)', '(category:shooting)' => '(category:shooter)'];
        foreach (['category_articles', 'pages'] as $table) {
            foreach (DB::table($table)->get(['id', 'body']) as $row) {
                $body = (array) json_decode((string) $row->body, true);
                $new = array_map(fn ($t) => is_string($t) ? strtr($t, $map) : $t, $body);
                if ($new !== $body) {
                    DB::table($table)->where('id', $row->id)->update(['body' => json_encode($new, JSON_UNESCAPED_UNICODE)]);
                }
            }
        }
    }
};
