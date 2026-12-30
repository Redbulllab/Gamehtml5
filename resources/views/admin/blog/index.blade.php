@extends('layouts.admin')

@section('title', 'Bài viết blog')

@section('content')
    @php
        use App\Models\BlogPost;
        $status = request('status');
        $filters = request()->only('locale', 'category', 'game_category', 'q');
    @endphp
    <header class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Bài viết blog</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.blog-categories.index') }}" class="wg-chip">Danh mục blog</a>
            <a href="{{ route('admin.blog.create') }}" class="wg-chip bg-brand-400 text-black hover:bg-orange-300">+ Viết bài</a>
        </div>
    </header>
    <nav aria-label="Trạng thái bài viết" class="mt-6 flex flex-wrap gap-x-5 gap-y-2 border-b border-white/10 text-sm whitespace-nowrap">
        @foreach (['' => 'Tất cả'] + BlogPost::STATUSES as $value => $label)
            @php $active = $value === (string) $status; @endphp
            <a href="{{ route('admin.blog.index', $filters + ['status' => $value ?: null]) }}" @if($active) aria-current="page" @endif
               @class(['flex items-center gap-2 border-b-2 pb-3 font-medium', $active ? 'border-brand-400 text-white' : 'border-transparent text-slate-400 hover:text-white'])>
                {{ $label }}
                <span class="rounded-md bg-ink-700 px-1.5 py-0.5 text-xs tabular-nums">{{ $value ? $counts->get($value, 0) : $counts->except('trash')->sum() }}</span>
            </a>
        @endforeach
    </nav>
    <form role="search" class="my-5 grid grid-cols-2 gap-2 xl:grid-cols-[minmax(12rem,1fr)_auto_auto_auto_auto]">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input class="wg-input h-11 bg-ink-800 max-xl:col-span-full" type="search" maxlength="250" name="q" aria-label="Tìm bài viết" placeholder="Tìm theo tiêu đề, slug hoặc mã bài…" value="{{ request('q') }}">
        <select name="locale" aria-label="Ngôn ngữ" class="wg-input h-11 bg-ink-800">
            <option value="">Mọi ngôn ngữ</option>
            @foreach (config('worldgame.locales') as $code => $language)
                <option value="{{ $code }}" @selected(request('locale') === $code)>{{ $language['name'] }}</option>
            @endforeach
        </select>
        @foreach (['category' => ['Danh mục blog', $blogCategories], 'game_category' => ['Thể loại game', $gameCategories]] as $field => [$label, $options])
            <select name="{{ $field }}" aria-label="{{ $label }}" class="wg-input h-11 min-w-0 bg-ink-800 xl:max-w-48">
                <option value="">{{ $label }}</option>
                @foreach ($options as $slug => $name)
                    <option value="{{ $slug }}" @selected(request($field) === (string) $slug)>{{ $name }}</option>
                @endforeach
            </select>
        @endforeach
        <div class="flex items-center gap-2">
            <button class="grow rounded-lg bg-brand-500 px-3 sm:px-5 py-3 text-sm font-semibold hover:bg-brand-600">Lọc bài</button>
            @if (array_filter($filters))<a href="{{ route('admin.blog.index', ['status' => $status]) }}" class="shrink-0 text-sm text-brand-400">Bỏ lọc</a>@endif
        </div>
    </form>
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-ink-800">
        <div class="hidden grid-cols-[minmax(0,1fr)_10rem_11rem_7rem] gap-4 border-b border-white/10 px-5 py-3 text-xs font-medium text-slate-400 xl:grid">
            <span>Tiêu đề và đường dẫn</span><span>Danh mục blog</span><span>Trạng thái · giờ VN</span><span class="text-right">Thao tác</span>
        </div>
        <ul class="divide-y divide-white/10">
            @forelse ($posts as $post)
                @php
                    $state = $post->status();
                    $params = [$post->post_key, $post->locale];
                    $topic = $blogCategories[$post->meta['blog_category'] ?? ''] ?? 'Chưa phân loại';
                    $date = $post->trashed() ? $post->deleted_at : ($post->is_draft ? $post->updated_at : $post->publishedAt());
                @endphp
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-3 px-4 py-4 hover:bg-white/[0.025] sm:grid-cols-[minmax(0,1fr)_10rem_auto] xl:grid-cols-[minmax(0,1fr)_10rem_11rem_7rem] xl:gap-4 xl:px-5">
                    <div class="flex min-w-0 items-start gap-3 max-sm:col-span-full">
                        <span class="rounded-md bg-white/10 px-2 py-1 text-xs font-semibold uppercase">{{ $post->locale }}</span>
                        <div class="min-w-0">
                            <h2 class="text-sm leading-relaxed font-semibold wrap-anywhere">
                                @if ($post->trashed())
                                    {{ $post->meta['title'] }}
                                @else
                                    <a href="{{ route('admin.blog.edit', $params) }}" class="hover:text-brand-400">{{ $post->meta['title'] }}</a>
                                @endif
                            </h2>
                            <div class="mt-1 truncate text-xs text-slate-400">{{ lroute('blog.show', ['slug' => $post->slug], $post->locale, false) }}</div>
                        </div>
                    </div>
                    <span class="min-w-0 text-xs leading-relaxed text-slate-300 max-sm:col-span-full max-xl:col-start-1 max-xl:row-start-2 max-xl:pl-11">{{ $topic }}</span>
                    <div class="flex flex-wrap items-center gap-2 text-xs sm:flex-col sm:items-start">
                        <span @class(['rounded-full px-2.5 py-1 font-medium', 'bg-emerald-400/10 text-emerald-300' => $state === 'published',
                            'bg-sky-400/10 text-sky-300' => $state === 'scheduled', 'bg-amber-400/10 text-amber-300' => $state === 'draft',
                            'bg-white/10 text-slate-300' => $state === 'trash'])>{{ BlogPost::STATUSES[$state] }}</span>
                        @if ($date)
                            <time datetime="{{ $date->toAtomString() }}" class="text-slate-400 tabular-nums">{{ $date->copy()->timezone(\App\Models\Game::PUBLICATION_TIMEZONE)->format('d/m/Y · H:i') }}</time>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 text-sm sm:justify-end">
                        @if ($post->trashed())
                            <form action="{{ route('admin.blog.restore', $params) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="revision" value="{{ $post->revision }}">
                                <button class="text-brand-400 hover:underline">Khôi phục</button>
                            </form>
                        @else
                            @if ($state === 'published')
                                <a href="{{ lroute('blog.show', ['slug' => $post->slug], $post->locale) }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-white">Xem ↗</a>
                            @endif
                            <a href="{{ route('admin.blog.edit', $params) }}" class="rounded-lg bg-ink-700 px-3 py-2 font-medium hover:bg-brand-500">Sửa</a>
                        @endif
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-400">Không tìm thấy bài viết.</li>
            @endforelse
        </ul>
    </div>
    <div class="mt-5">{{ $posts->links() }}</div>
@endsection
