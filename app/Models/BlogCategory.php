<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class BlogCategory extends Model
{
    use HasTranslations;

    public array $translatable = ['name'];

    protected $fillable = ['slug', 'name'];

    /** Bài Markdown và bản sửa trong quản trị đều lưu slug ở trường blog_category. */
    public static function names(string $locale): array
    {
        return self::orderBy('id')->get()->mapWithKeys(
            fn (self $category) => [$category->slug => $category->getTranslation('name', $locale)]
        )->all();
    }
}
