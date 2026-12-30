<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/** Một bản ngôn ngữ. Bài từ Markdown chỉ được ghi vào DB khi quản trị viên sửa hoặc gỡ. */
class BlogPost extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'published' => 'Đã xuất bản',
        'scheduled' => 'Đã lên lịch',
        'draft' => 'Bản nháp',
        'trash' => 'Thùng rác',
    ];

    protected $fillable = ['post_key', 'locale', 'slug', 'meta', 'body', 'faq', 'is_draft'];

    protected function casts(): array
    {
        return ['meta' => 'array', 'is_draft' => 'boolean'];
    }

    public function publishedAt(): ?Carbon
    {
        return isset($this->meta['date']) ? Carbon::parse($this->meta['date']) : null;
    }

    public function status(): string
    {
        if ($this->trashed()) {
            return 'trash';
        }
        if ($this->is_draft) {
            return 'draft';
        }

        return $this->publishedAt()?->isFuture() ? 'scheduled' : 'published';
    }

    public function slugs(): array
    {
        return array_filter([$this->slug, ...explode(',', $this->meta['aliases'] ?? '')]);
    }

    public function gameCategories(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->meta['categories'] ?? ''))));
    }
}
