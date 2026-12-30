<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\LogsAdminActions;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\Category;
use App\Models\Tag;
use App\Services\Content\ContentRepository;
use App\Services\Media\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

/** Danh mục game, tag và danh mục blog. */
class CatalogController extends Controller
{
    use LogsAdminActions;

    public function __construct(private readonly ImageProcessor $images) {}

    public function index(): View
    {
        return view('admin.catalog.index', [
            'categories' => Category::withCount('games')->with('article')->orderBy('sort_order')->get(),
            'tags' => Tag::withCount('games as usage_count')->orderBy('slug')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $category = $this->saveCategory($request, new Category);
        $this->logAction($request, 'category.create', $category);

        return back()->with('success', 'Đã thêm danh mục.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $this->saveCategory($request, $category);
        $this->logAction($request, 'category.update', $category);

        return back()->with('success', 'Đã lưu danh mục.');
    }

    public function destroyCategory(Request $request, Category $category): RedirectResponse
    {
        $this->logAction($request, 'category.delete', $category, ['slug' => $category->slug]);
        $category->delete();
        $this->images->delete($category->icon_path);

        return back()->with('success', 'Đã xóa danh mục.');
    }

    public function blogCategories(ContentRepository $content): View
    {
        $counts = $content->blogSources()->countBy('meta.blog_category');
        $categories = BlogCategory::orderBy('id')->get();
        foreach ($categories as $category) {
            $category->usage_count = $counts->get($category->slug, 0);
        }

        return view('admin.blog.categories', compact('categories'));
    }

    public function saveBlogCategory(Request $request, BlogCategory $blogCategory): RedirectResponse
    {
        $data = $this->labelData($request, $blogCategory);
        if ($blogCategory->exists && $data['slug'] !== $blogCategory->slug) {
            $this->ensureUnused($blogCategory);
        }
        $blogCategory->fill($data)->save();
        $this->logAction($request, $blogCategory->wasRecentlyCreated ? 'blog_category.create' : 'blog_category.update', $blogCategory);

        return back()->with('success', 'Đã lưu danh mục blog.');
    }

    public function destroyBlogCategory(Request $request, BlogCategory $blogCategory): RedirectResponse
    {
        $this->ensureUnused($blogCategory);
        $this->logAction($request, 'blog_category.delete', $blogCategory, ['slug' => $blogCategory->slug]);
        $blogCategory->delete();

        return back()->with('success', 'Đã xóa danh mục blog.');
    }

    private function ensureUnused(BlogCategory $category): void
    {
        // Tính cả bài từ file, bản nháp, bài hẹn giờ và bài có thể khôi phục.
        if (app(ContentRepository::class)->blogSources()->contains('meta.blog_category', $category->slug)) {
            throw ValidationException::withMessages(['slug' => 'Hãy chuyển các bài sang danh mục khác trước khi đổi slug hoặc xóa.']);
        }
    }

    public function storeTag(Request $request): RedirectResponse
    {
        $tag = Tag::create($this->labelData($request, new Tag));
        $this->logAction($request, 'tag.create', $tag);

        return back()->with('success', 'Đã thêm tag.');
    }

    public function updateTag(Request $request, Tag $tag): RedirectResponse
    {
        $tag->update($this->labelData($request, $tag));
        $this->logAction($request, 'tag.update', $tag);

        return back()->with('success', 'Đã lưu tag.');
    }

    public function destroyTag(Request $request, Tag $tag): RedirectResponse
    {
        $this->logAction($request, 'tag.delete', $tag, ['slug' => $tag->slug]);
        $tag->delete();

        return back()->with('success', 'Đã xóa tag.');
    }

    /** Lưu danh mục + ảnh icon: ảnh mới chỉ thay ảnh cũ khi lưu DB thành công */
    private function saveCategory(Request $request, Category $category): Category
    {
        $data = $this->categoryData($request, $category);
        $article = Arr::pull($data, 'article');
        $old = $category->icon_path;
        $uploaded = null;
        if ($file = $request->file('icon_file')) {
            try {
                $data['icon_path'] = $uploaded = $this->images->icon($file, 'categories');
            } catch (RuntimeException) {
                throw ValidationException::withMessages(['icon_file' => 'Ảnh icon không đọc được hoặc không hợp lệ.']);
            }
        } elseif ($request->boolean('remove_icon')) {
            $data['icon_path'] = null;
        }

        try {
            DB::transaction(function () use ($category, $data, $article) {
                $category->fill($data)->save();
                // Chỉ tạo bản ghi bài viết khi có nội dung
                if ($category->article || array_filter(Arr::flatten($article))) {
                    $category->article()->updateOrCreate([], $article);
                }
            });
        } catch (\Throwable $error) {
            $this->images->delete($uploaded);
            throw $error;
        }
        if (array_key_exists('icon_path', $data) && $old !== $data['icon_path']) {
            $this->images->delete($old);
        }

        return $category;
    }

    private function categoryData(Request $request, Category $category): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name_vi'))]);
        $data = $request->validate([
            'name_vi' => ['required', 'string', 'max:60'],
            'name_en' => ['nullable', 'string', 'max:60'],
            'description_vi' => ['nullable', 'string', 'max:300'],
            'description_en' => ['nullable', 'string', 'max:300'],
            'slug' => ['required', 'regex:/^[a-z0-9-]+$/', 'max:80', Rule::unique('categories', 'slug')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:20'],
            'icon_file' => ['nullable', 'file', 'mimes:svg,png,jpg,jpeg', 'max:1024'],
            'remove_icon' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
            'body_vi' => ['nullable', 'string', 'max:50000'],
            'body_en' => ['nullable', 'string', 'max:50000'],
            'faq_vi' => ['nullable', 'string', 'max:20000'],
            'faq_en' => ['nullable', 'string', 'max:20000'],
        ]);
        // Đủ 2 ngôn ngữ (ô để trống = null) để xóa được bản dịch cũ
        $translations = fn (string $field) => ['vi' => $data[$field.'_vi'] ?? null, 'en' => $data[$field.'_en'] ?? null];

        return [
            'slug' => $data['slug'],
            'name' => array_filter($translations('name')),
            'description' => $translations('description'),
            'icon' => $data['icon'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
            'article' => ['body' => $translations('body'), 'faq' => $translations('faq')],
        ];
    }

    private function labelData(Request $request, Tag|BlogCategory $label): array
    {
        $slug = $request->input('slug') ?: $request->input('name_vi');
        $request->merge(['slug' => is_string($slug) ? Str::slug($slug) : null]);
        $data = $request->validate([
            'name_vi' => ['required', 'string', 'max:40'],
            'name_en' => [$label instanceof BlogCategory ? 'required' : 'nullable', 'string', 'max:40'],
            'slug' => ['required', 'regex:/^[a-z0-9-]+$/', 'max:80', Rule::unique($label->getTable(), 'slug')->ignore($label->id)],
        ]);

        return ['slug' => $data['slug'], 'name' => array_filter(['vi' => $data['name_vi'], 'en' => $data['name_en'] ?? null])];
    }
}
