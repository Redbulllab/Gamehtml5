<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\LogsAdminActions;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Game;
use App\Services\Content\ContentRepository;
use App\Support\Localization;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BlogController extends Controller
{
    use LogsAdminActions;

    public function __construct(private readonly ContentRepository $content) {}

    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:250'],
            'locale' => ['nullable', Rule::in(Localization::locales())],
            'status' => ['nullable', Rule::in(array_keys(BlogPost::STATUSES))],
            'category' => ['nullable', 'string', 'max:80'],
            'game_category' => ['nullable', 'string', 'max:80'],
        ]);
        $query = Str::lower(trim($request->string('q')));
        $locale = $request->query('locale');
        $category = $request->query('category');
        $gameCategory = $request->query('game_category');
        $status = $request->query('status');
        $posts = $this->content->blogSources()->filter(fn (BlogPost $post) => (! $locale || $locale === $post->locale)
            && ($category === null || $category === ($post->meta['blog_category'] ?? null))
            && ($gameCategory === null || in_array($gameCategory, $post->gameCategories(), true))
            && ($query === '' || str_contains(Str::lower(($post->meta['title'] ?? '').' '.$post->slug.' '.$post->post_key), $query))
        );
        $counts = $posts->countBy(fn (BlogPost $post) => $post->status());
        $posts = $posts->filter(fn (BlogPost $post) => $status ? $status === $post->status() : ! $post->trashed())
            ->sortBy(function (BlogPost $post) {
                $published = $post->publishedAt();
                if ($post->status() === 'scheduled') {
                    return $published->timestamp;
                }

                return -($post->updated_at?->timestamp ?? $published?->timestamp ?? 0);
            });
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 20;
        $paginator = new LengthAwarePaginator($posts->forPage($page, $perPage)->values(), $posts->count(), $perPage, $page, [
            'path' => $request->url(),
        ]);

        return view('admin.blog.index', [
            'posts' => $paginator->withQueryString(), 'counts' => $counts,
            'blogCategories' => BlogCategory::names('vi'),
            'gameCategories' => $this->gameCategoryNames(),
        ]);
    }

    public function edit(?string $key = null, ?string $locale = null): View
    {
        $posts = $key === null ? collect() : $this->content->blogSources()->whereStrict('post_key', $key)->keyBy('locale');
        abort_if($key !== null && $posts->isEmpty(), 404);
        $post = $posts->get($locale);
        abort_if($post?->trashed(), 404);
        $source = $post ?? $posts->first();
        $gameCategories = $this->gameCategoryNames();
        foreach ($source?->gameCategories() ?? [] as $slug) {
            $gameCategories[$slug] ??= $slug;
        }

        return view('admin.blog.edit', [
            'key' => $key, 'locale' => $locale, 'post' => $post, 'translations' => $posts,
            'blogCategories' => BlogCategory::names('vi'),
            'gameCategories' => $gameCategories, 'source' => $source,
            'games' => Game::published()->orderBy('slug')->get(['slug', 'name']),
        ]);
    }

    private function gameCategoryNames(): array
    {
        return Category::orderBy('sort_order')->get()->mapWithKeys(
            fn (Category $category) => [$category->slug => $category->getTranslation('name', 'vi')]
        )->all();
    }

    public function save(Request $request, ?string $key = null, ?string $locale = null): RedirectResponse
    {
        $slug = $request->input('slug') ?: $request->input('title');
        $request->merge([
            'locale' => $locale ?? $request->input('locale'),
            'slug' => is_string($slug) ? Str::slug($slug) : null,
        ]);
        $data = $request->validate([
            'locale' => ['required', Rule::in(Localization::locales())],
            'title' => ['required', 'string', 'max:250'],
            'slug' => ['required', 'regex:/^[a-z0-9-]+$/', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'required_unless:status,draft', 'string', 'max:150000'],
            'faq' => ['nullable', 'string', 'max:30000'],
            'cover' => ['nullable', 'string', 'regex:/^[a-z0-9-]+$/', 'max:160'],
            'games' => ['nullable', 'string', 'max:5000', 'regex:/^[a-z0-9-]+(?:\s*,\s*[a-z0-9-]+)*$/'],
            'blog_category' => ['nullable', 'string', 'max:80', Rule::exists('blog_categories', 'slug')],
            'categories' => ['sometimes', 'array', 'max:100'],
            'categories.*' => ['string', 'distinct', 'max:80', 'regex:/^[a-z0-9-]+$/'],
            'status' => ['required', Rule::in(['draft', 'scheduled', 'published'])],
            'published_at' => ['exclude_unless:status,scheduled', 'required', 'date_format:Y-m-d\TH:i'],
        ], [
            'blog_category.exists' => 'Danh mục blog không còn tồn tại. Hãy chọn lại.',
            'games.regex' => 'Nhập các slug game cách nhau bằng dấu phẩy.',
            'body.required_unless' => 'Hãy nhập nội dung trước khi đăng hoặc lên lịch.',
            'published_at.required' => 'Hãy chọn ngày và giờ đăng bài.',
        ]);
        $posts = $this->content->blogSources();
        $locale = $data['locale'];
        if ($key === null) {
            $key = $data['slug'];
            if ($posts->containsStrict('post_key', $key)) {
                throw ValidationException::withMessages(['slug' => 'Mã bài đã tồn tại. Chọn slug khác hoặc mở bài cũ để thêm bản dịch.']);
            }
        } else {
            abort_unless($posts->containsStrict('post_key', $key), 404);
        }

        $post = $posts->get($key.'.'.$locale);
        abort_if($post?->trashed(), 404);
        $previous = $post?->slug;
        foreach ($posts as $other) {
            if ($other->locale === $locale && $other->post_key !== $key && in_array($data['slug'], $other->slugs(), true)) {
                throw $this->duplicateSlug();
            }
        }
        $meta = $post?->meta ?? [];
        if ($previous && $previous !== $data['slug']) {
            $meta['aliases'] = implode(',', array_diff($post->slugs(), [$data['slug']]));
        }
        $date = $this->publicationDate($data, $post);
        $meta = array_replace($meta, [
            'title' => $data['title'], 'description' => $data['description'] ?? '',
            'cover' => $data['cover'] ?? '', 'games' => $data['games'] ?? '',
            'blog_category' => $request->input('blog_category', $meta['blog_category'] ?? null),
            'categories' => implode(', ', $data['categories'] ?? []),
            'date' => $date, 'updated' => $data['status'] === 'scheduled' ? $date : now()->toAtomString(),
        ]);
        $action = $post ? 'blog.update' : 'blog.create';
        $post ??= new BlogPost(['post_key' => $key, 'locale' => $locale]);
        $post->fill([
            'slug' => $data['slug'], 'meta' => $meta, 'body' => $data['body'] ?? '',
            'faq' => $data['faq'] ?? null, 'is_draft' => $data['status'] === 'draft',
        ]);
        $this->persist($request, $post, $action);

        return redirect()->route('admin.blog.edit', [$key, $locale])->with('success', 'Đã lưu bài viết. '.BlogPost::STATUSES[$post->status()].'.');
    }

    private function publicationDate(array $data, ?BlogPost $post): ?string
    {
        if ($data['status'] === 'draft') {
            return null;
        }
        if ($data['status'] === 'published') {
            return $post?->status() === 'published' ? ($post->meta['date'] ?? null) : now()->toAtomString();
        }
        $date = Carbon::createFromFormat('!Y-m-d\TH:i', $data['published_at'], Game::PUBLICATION_TIMEZONE);
        if (! $date->isFuture()) {
            throw ValidationException::withMessages(['published_at' => 'Giờ đăng phải ở tương lai, theo giờ Việt Nam.']);
        }

        return $date->toAtomString();
    }

    public function destroy(Request $request, string $key, string $locale): RedirectResponse
    {
        $post = $this->content->blogSources()->get($key.'.'.$locale);
        abort_unless($post && ! $post->trashed(), 404);
        $post->deleted_at = now();
        $this->persist($request, $post, 'blog.delete');

        return redirect()->route('admin.blog.index')->with('success', 'Đã chuyển bản '.strtoupper($locale).' vào thùng rác.');
    }

    public function restore(Request $request, string $key, string $locale): RedirectResponse
    {
        $post = BlogPost::onlyTrashed()->where('post_key', $key)->where('locale', $locale)->firstOrFail();
        $post->deleted_at = null;
        $post->is_draft = true;
        $this->persist($request, $post, 'blog.restore');

        return redirect()->route('admin.blog.edit', [$key, $locale])->with('success', 'Đã khôi phục dưới dạng bản nháp.');
    }

    private function persist(Request $request, BlogPost $post, string $action): void
    {
        $request->validate(['revision' => ['required', 'integer']]);
        try {
            DB::transaction(function () use ($request, $post, $action) {
                $current = BlogPost::withTrashed()->where('post_key', $post->post_key)
                    ->where('locale', $post->locale)->lockForUpdate()->value('revision');
                if ($request->integer('revision') !== (int) $current) {
                    throw ValidationException::withMessages(['revision' => 'Bài đã thay đổi. Hãy tải lại trang trước khi lưu.']);
                }
                $post->revision = (int) $current + 1;
                $post->save();
                $this->logAction($request, $action, $post, ['key' => $post->post_key, 'locale' => $post->locale]);
            });
        } catch (UniqueConstraintViolationException) {
            throw $this->duplicateSlug();
        }
        $this->content->refreshBlog();
    }

    private function duplicateSlug(): ValidationException
    {
        return ValidationException::withMessages(['slug' => 'Slug đã được dùng cho bài khác trong ngôn ngữ này.']);
    }
}
