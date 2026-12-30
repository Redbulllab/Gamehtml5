<?php

namespace App\Services\Content;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Game;
use App\Support\CatalogCache;
use App\Support\Localization;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Nội dung Markdown:
 *   Bài gốc trong resources/content/blog/<key>.<locale>.md, bản chỉnh sửa theo ngôn ngữ lưu trong blog_posts.
 *   bài giới thiệu + FAQ danh mục, trang tĩnh: nhập ở quản trị (lưu DB), hiển thị qua markdown()
 *
 * Liên kết nội bộ viết dạng [chữ](game:slug) [chữ](category:slug) [chữ](post:key) [chữ](page:about)
 * -> tự thành URL đúng ngôn ngữ. Đoạn chỉ có {{games:a,b,c}} -> hàng thẻ game.
 * Bài có date ở tương lai được tự đăng khi tới ngày (lên lịch đăng bài).
 *
 * Kết quả phân tích được cache; khoá cache đổi khi file blog đổi (tên + thời gian sửa) hoặc nội dung nhập ở quản trị đổi.
 */
class ContentRepository
{
    private const BLOG_VERSION = 'content:blog:version';

    private const PAGE_ROUTES = [
        'about' => 'about', 'blog' => 'blog.index', 'new' => 'games.new', 'popular' => 'games.popular',
        'leaderboard' => 'leaderboards.index', 'contact' => 'contact', 'home' => 'home',
    ];

    /** @var array<string, array<string, ContentDoc>>|null key => locale => doc */
    private ?array $docs = null;

    /** @var array{game: array<string,int>, category: array<string,int>}|null slug đang hiển thị (1 lần truy vấn/request) */
    private ?array $live = null;

    public function __construct(private ?string $root = null)
    {
        $this->root ??= resource_path('content');
    }

    // ------------------------------------------------------------------ blog

    /** Bài đã đăng của 1 ngôn ngữ, mới nhất trước @return list<ContentDoc> */
    public function posts(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $posts = array_values(array_filter(
            array_map(fn (array $byLocale) => $byLocale[$locale] ?? null, $this->load()),
            fn (?ContentDoc $d) => $d && $d->isPublished(),
        ));
        usort($posts, fn (ContentDoc $a, ContentDoc $b) => [$b->date()?->timestamp, $a->key] <=> [$a->date()?->timestamp, $b->key]);

        return $posts;
    }

    public function post(string $slug, ?string $locale = null): ?ContentDoc
    {
        foreach ($this->posts($locale) as $post) {
            if ($post->slug() === $slug) {
                return $post;
            }
        }

        return null;
    }

    /** Các bản ngôn ngữ của 1 bài @return array<string, ContentDoc> */
    public function translations(string $key): array
    {
        return array_filter($this->load()[$key] ?? [], fn (ContentDoc $d) => $d->isPublished());
    }

    /** Bài viết có nhắc tới game @return list<ContentDoc> */
    public function postsForGame(string $gameSlug, int $limit = 3, ?string $locale = null): array
    {
        return array_slice(array_values(array_filter($this->posts($locale), fn (ContentDoc $p) => in_array($gameSlug, $p->list('games'), true))), 0, $limit);
    }

    /** Bài viết liên quan tới danh mục @return list<ContentDoc> */
    public function postsForCategory(string $categorySlug, int $limit = 3, ?string $locale = null): array
    {
        return array_slice(array_values(array_filter($this->posts($locale), fn (ContentDoc $p) => in_array($categorySlug, $p->list('categories'), true))), 0, $limit);
    }

    /** Bài liên quan: cùng danh mục/game nhiều nhất @return list<ContentDoc> */
    public function related(ContentDoc $post, int $limit = 3): array
    {
        $scored = [];
        foreach ($this->posts($post->locale) as $other) {
            if ($other->key === $post->key) {
                continue;
            }
            $score = count(array_intersect($post->list('categories'), $other->list('categories'))) * 2
                + count(array_intersect($post->list('games'), $other->list('games')));
            $scored[] = [$score, $other];
        }
        usort($scored, fn ($a, $b) => $b[0] <=> $a[0]);

        return array_slice(array_column($scored, 1), 0, $limit);
    }

    /** Ảnh bìa = ảnh đại diện của game "cover" (thiếu thì game đầu tiên) @param list<ContentDoc> $posts @return array<string,string> key => URL */
    public function covers(array $posts): array
    {
        $pick = fn (ContentDoc $p) => $p->get('cover') ?? ($p->list('games')[0] ?? null);
        $slugs = array_values(array_filter(array_map($pick, $posts)));
        if (! $slugs) {
            return [];
        }
        $thumbs = Game::published()->whereIn('slug', $slugs)->get()->mapWithKeys(fn (Game $g) => [$g->slug => $g->thumbnailUrl()]);
        $out = [];
        foreach ($posts as $p) {
            if (($slug = $pick($p)) && ($url = $thumbs->get($slug))) {
                $out[$p->key] = $url;
            }
        }

        return $out;
    }

    // ---------------------------------------------------------- danh mục / trang

    /**
     * Markdown nhập ở quản trị -> ContentDoc (cache theo nội dung). $faq: các câu hỏi dạng "### Câu hỏi" + câu trả lời.
     * Không có nội dung => null.
     */
    public function markdown(string $type, string $key, ?string $body, ?string $faq = null, array $meta = [], ?string $locale = null): ?ContentDoc
    {
        if (blank($body) && blank($faq)) {
            return null;
        }
        $locale ??= app()->getLocale();
        $postSlugs = $this->postSlugs();
        $hash = md5(serialize([$type, $key, $locale, $meta, $body, $faq, $postSlugs]));

        return Cache::remember("content:md:{$hash}", now()->addWeek(),
            fn () => $this->parse($type, $key, $locale, $meta, (string) $body, (string) $faq, $postSlugs));
    }

    // ---------------------------------------------------------- hiển thị

    /** Thay chỗ đặt <!--wg-games:a,b--> bằng hàng thẻ game (chỉ game đã xuất bản) */
    public function expand(string $html): string
    {
        // Bài viết trước, game đăng sau: link tới game/thể loại chưa có => chữ thường (không link 404, không link trang trống)
        $live = $this->live ??= [
            'game' => Game::published()->pluck('id', 'slug')->all(),
            'category' => Category::active()->whereHas('games', fn ($q) => $q->published())->pluck('id', 'slug')->all(),
        ];
        $html = preg_replace_callback('#<a href="[^"]*/(game|category|the-loai)/([a-z0-9-]+)">(.*?)</a>#s',
            fn ($m) => isset($live[$m[1] === 'game' ? 'game' : 'category'][$m[2]]) ? $m[0] : $m[3], $html);

        // Kiểm tra khi hiển thị để liên kết tự bật đúng lịch dù Markdown đã được cache.
        if (str_contains($html, '/blog/')) {
            $blog = preg_quote(lroute('blog.index'), '#');
            $html = preg_replace_callback('#<a href="'.$blog.'/([a-z0-9-]+)">(.*?)</a>#s',
                fn ($m) => $this->post($m[1]) ? $m[0] : $m[2], $html);
        }
        // Dòng "Đọc tiếp" trỏ tới bài chưa đăng => ẩn cả dòng, tới ngày tự hiện
        $html = preg_replace('#<p>(?:Đọc tiếp|Read next): (?:(?!<a |</p>).)*</p>\s*#su', '', $html);

        if (! preg_match_all('/<!--wg-games:([a-z0-9,-]+)-->/', $html, $m)) {
            return $html;
        }
        $slugs = array_unique(array_merge(...array_map(fn ($s) => explode(',', $s), $m[1])));
        $games = Game::published()->whereIn('slug', $slugs)->get()->keyBy('slug');

        return preg_replace_callback('/<!--wg-games:([a-z0-9,-]+)-->/', function ($match) use ($games) {
            $list = collect(explode(',', $match[1]))->map(fn ($s) => $games->get($s))->filter()->values();

            return $list->isEmpty() ? '' : view('components.content-games', ['games' => $list])->render();
        }, $html);
    }

    // ---------------------------------------------------------- đọc & phân tích

    /**
     * Đọc cả bản nháp và thùng rác để bài đã gỡ không xuất hiện lại từ file sau khi deploy.
     * @return Collection<string, BlogPost>
     */
    public function blogSources(): Collection
    {
        $posts = BlogPost::withTrashed()->get()->keyBy(fn (BlogPost $post) => $post->post_key.'.'.$post->locale);
        foreach ($this->blogFiles() as $file) {
            $id = basename($file, '.md');
            if ($posts->has($id) || ! preg_match('/^(.+)\.([a-z]{2})$/', $id, $matches)
                || ! in_array($matches[2], Localization::locales(), true)) {
                continue;
            }
            [, $key, $locale] = $matches;
            [$meta, $text] = self::splitFrontMatter((string) file_get_contents($file));
            [$body, $faq] = array_pad(preg_split('/^<!--\s*faq\s*-->\s*$/mi', $text, 2), 2, '');
            $slug = $meta['slug'] ?? $key;
            unset($meta['slug']);
            $posts->put($id, new BlogPost([
                'post_key' => $key, 'locale' => $locale, 'slug' => $slug, 'meta' => $meta,
                'body' => trim($body), 'faq' => trim($faq), 'is_draft' => false,
            ]));
        }

        return $posts;
    }

    private function blogFiles(): array
    {
        return glob("{$this->root}/blog/*.md") ?: [];
    }

    public function refreshBlog(): void
    {
        $this->docs = null;
        Cache::forever(self::BLOG_VERSION, (string) Str::uuid());
        CatalogCache::flush();
    }

    /** @return array<string, array<string, ContentDoc>> */
    private function load(): array
    {
        if ($this->docs !== null) {
            return $this->docs;
        }

        $files = array_map(fn ($file) => $file.':'.filemtime($file).':'.filesize($file), $this->blogFiles());
        $signature = md5(implode('|', $files).'|'.Cache::get(self::BLOG_VERSION));

        // Mỗi kho chỉ cần một bản HTML trong cache, kể cả khi bài được sửa nhiều lần.
        $cacheKey = 'content:blog:'.md5($this->root);
        $cached = Cache::get($cacheKey);
        if (($cached['signature'] ?? null) === $signature) {
            return $this->docs = $cached['docs'];
        }

        $posts = $this->blogSources()->reject(fn (BlogPost $post) => $post->trashed() || $post->is_draft);
        // Lấy đủ slug trước khi chuyển liên kết post:key trong cả hai ngôn ngữ.
        $slugs = [];
        foreach ($posts as $post) {
            $slugs[$post->locale][$post->post_key] = $post->slug;
        }
        $docs = [];
        foreach ($posts as $post) {
            $docs[$post->post_key][$post->locale] = $this->parse(
                'blog', $post->post_key, $post->locale, ['slug' => $post->slug] + $post->meta,
                $post->body, (string) $post->faq, $slugs,
            );
        }
        Cache::put($cacheKey, compact('signature', 'docs'), now()->addDay());

        return $this->docs = $docs;
    }

    /** slug bài blog để đổi link post:key @return array<string, array<string,string>> locale => key => slug */
    private function postSlugs(): array
    {
        $slugs = [];
        foreach ($this->load() as $key => $byLocale) {
            foreach ($byLocale as $locale => $doc) {
                $slugs[$locale][$key] = $doc->slug();
            }
        }

        return $slugs;
    }

    /** @param array<string, array<string,string>> $postSlugs */
    private function parse(string $type, string $key, string $locale, array $meta, string $main, string $faqMd, array $postSlugs): ContentDoc
    {
        $html = $this->render($main, $locale, $postSlugs, $type);
        [$html, $toc] = $this->headingIds($html);
        $faq = [];
        foreach (preg_split('/^###\s+/m', trim(str_replace("\r\n", "\n", $faqMd))) as $chunk) {
            if (trim($chunk) === '') {
                continue;
            }
            [$q, $a] = array_pad(explode("\n", $chunk, 2), 2, '');
            $faq[] = ['q' => trim($q), 'a' => $this->render(trim($a), $locale, $postSlugs, $type)];
        }
        $words = str_word_count(strip_tags($html.implode(' ', array_column($faq, 'a'))), 0, 'àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴÈÉẸẺẼÊỀẾỆỂỄÌÍỊỈĨÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠÙÚỤỦŨƯỪỨỰỬỮỲÝỴỶỸĐ0123456789');

        return new ContentDoc($type, $key, $locale, $meta, $html, $toc, $faq, $words);
    }

    /** Tách front matter "--- key: value ---" khỏi thân bài @return array{0: array<string,string>, 1: string} */
    public static function splitFrontMatter(string $text): array
    {
        $text = str_replace("\r\n", "\n", ltrim($text, "\u{FEFF}"));
        if (! preg_match('/^---\n(.*?)\n---\n?(.*)$/s', $text, $m)) {
            return [[], $text];
        }
        $meta = [];
        foreach (explode("\n", $m[1]) as $line) {
            if (preg_match('/^([a-z_]+):\s*(.*)$/i', $line, $kv)) {
                $meta[strtolower($kv[1])] = trim($kv[2], " \t\"'");
            }
        }

        return [$meta, $m[2]];
    }

    /** @param array<string, array<string,string>> $postSlugs */
    private function render(string $md, string $locale, array $postSlugs, string $type): string
    {
        // Liên kết nội bộ -> URL đúng ngôn ngữ
        $md = preg_replace_callback('/\]\((game|category|post|page):([a-z0-9-]+)\)/', function ($m) use ($locale, $postSlugs) {
            $url = match ($m[1]) {
                'game' => lroute('games.show', ['game' => $m[2]], $locale),
                'category' => lroute('categories.show', ['category' => $m[2]], $locale),
                'post' => isset($postSlugs[$locale][$m[2]]) ? lroute('blog.show', ['slug' => $postSlugs[$locale][$m[2]]], $locale) : lroute('blog.index', [], $locale),
                'page' => lroute(self::PAGE_ROUTES[$m[2]] ?? 'home', [], $locale),
            };

            return ']('.$url.')';
        }, $md);

        $html = Str::markdown($md, ['html_input' => $type === 'blog' ? 'strip' : 'allow', 'allow_unsafe_links' => false]);

        // {{games:a,b}} -> chỗ đặt hàng thẻ game
        $html = preg_replace_callback('/<p>\{\{\s*games:\s*([a-z0-9,\s-]+)\}\}<\/p>/', fn ($m) => '<!--wg-games:'.preg_replace('/\s+/', '', $m[1]).'-->', $html);
        // Liên kết ra ngoài: mở tab mới
        $host = preg_quote(parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost', '#');
        $html = preg_replace('#<a href="(https?://(?!'.$host.')[^"]+)"#', '<a href="$1" target="_blank" rel="noopener"', $html);
        // Bảng cuộn ngang trên điện thoại
        $html = str_replace(['<table>', '</table>'], ['<div class="wg-table"><table>', '</table></div>'], $html);

        return trim($html);
    }

    /** Gắn id cho <h2> (mục lục, link #neo) @return array{0:string, 1: list<array{id:string,text:string}>} */
    private function headingIds(string $html): array
    {
        $toc = [];
        $html = preg_replace_callback('#<h2>(.*?)</h2>#s', function ($m) use (&$toc) {
            $text = trim(html_entity_decode(strip_tags($m[1])));
            $id = Str::slug($text) ?: 'muc-'.(count($toc) + 1);
            while (in_array($id, array_column($toc, 'id'), true)) {
                $id .= '-2';
            }
            $toc[] = ['id' => $id, 'text' => $text];

            return '<h2 id="'.$id.'">'.$m[1].'</h2>';
        }, $html);

        return [$html, $toc];
    }
}
