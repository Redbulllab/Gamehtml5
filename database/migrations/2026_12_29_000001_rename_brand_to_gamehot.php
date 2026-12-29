<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Đổi tên thương hiệu "gamehotcc" => "Gamehot" trong nội dung đã lưu ở database.
 * Không đụng tên miền, email, đường dẫn (ví dụ ten@gamehotcc.com giữ nguyên).
 */
return new class extends Migration
{
    private const TABLES = [
        'pages' => ['title', 'description', 'lead', 'body'],
        'category_articles' => ['body', 'faq'],
        'categories' => ['description'],
        'games' => ['description', 'instructions', 'meta_title', 'meta_description'],
        'site_settings' => ['settings'],
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table => $columns) {
            foreach (DB::table($table)->select(['id', ...$columns])->orderBy('id')->lazyById() as $row) {
                $changed = [];
                foreach ($columns as $column) {
                    $data = json_decode((string) $row->$column, true);
                    if (! is_array($data)) {
                        continue;
                    }
                    $new = $data;
                    array_walk_recursive($new, function (&$value) {
                        if (is_string($value)) {
                            $value = preg_replace('~(?<![@/.\w-])gamehotcc(?![@\w-]|\.\w)~iu', 'Gamehot', $value);
                        }
                    });
                    if ($new !== $data) {
                        $changed[$column] = json_encode($new, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                    }
                }
                if ($changed) {
                    DB::table($table)->where('id', $row->id)->update($changed);
                }
            }
        }
    }

    public function down(): void {}
};
