@extends('layouts.app')

@section('title', __('Sơ đồ trang web'))
@section('description', __('Danh sách đầy đủ mọi game, danh mục và tag trên :app – tìm nhanh game bạn muốn chơi.', ['app' => config('app.name')]))

@section('content')
    @php $posts = app(\App\Services\Content\ContentRepository::class)->posts(); @endphp
    <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-extrabold tracking-tight">{{ __('Sơ đồ trang web') }}</h1>
        <a href="{{ route('sitemap') }}" class="wg-chip font-mono text-xs">sitemap.xml ↗</a>
    </header>
    <nav aria-label="{{ __('Trang chính') }}" class="mb-5 flex flex-wrap gap-x-5 gap-y-3 border-y border-white/10 py-4 text-sm font-medium text-slate-300">
        @foreach ([
            'home' => 'Trang chủ', 'games.new' => 'Game mới', 'games.popular' => 'Chơi nhiều',
            'leaderboards.index' => 'Bảng xếp hạng', 'blog.index' => 'Blog', 'about' => 'Giới thiệu',
            'contact' => 'Liên hệ', 'privacy' => 'Chính sách bảo mật', 'terms' => 'Điều khoản sử dụng',
        ] as $route => $label)
            <a href="{{ lroute($route) }}" class="hover:text-brand-400">{{ __($label) }}</a>
        @endforeach
    </nav>

    <div class="grid items-start gap-5 xl:grid-cols-[2fr_1fr]">
        <section class="wg-card">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold">{{ __('Danh mục') }} <span class="text-slate-400">{{ $categories->count() }}</span></h2>
                <a href="#games" class="text-sm font-semibold text-brand-400">{{ __('Tất cả game') }} ({{ $games->count() }}) ↓</a>
            </div>
            <div class="grid items-start gap-2 sm:grid-cols-2">
                @foreach ($categories as $category)
                    <details class="group overflow-hidden rounded-xl bg-white/5 text-sm">
                        <summary class="flex cursor-pointer items-center gap-3 p-3 font-semibold hover:bg-white/5">
                            <x-category-icon :category="$category" class="text-brand-400" /> {{ $category->name }}
                            <span class="ml-auto text-xs text-slate-400">{{ $category->games->count() }}</span>
                            <span class="text-brand-400 group-open:rotate-45" aria-hidden="true">＋</span>
                        </summary>
                        <ul class="max-h-80 overflow-y-auto border-t border-white/10 p-3 text-slate-300 [&_a]:block [&_a]:py-1 [&_a:hover]:text-brand-400">
                            <li><a href="{{ lroute('categories.show', $category) }}" class="font-bold text-brand-400">{{ $category->name }} →</a></li>
                            @foreach ($category->games as $game)
                                <li><a href="{{ $game->url() }}">{{ $game->name }}</a></li>
                            @endforeach
                        </ul>
                    </details>
                @endforeach
            </div>
        </section>
        <section class="wg-card">
            <h2 class="mb-2 text-lg font-bold">{{ __('Blog game') }}</h2>
            <ul class="max-h-96 divide-y divide-white/10 overflow-y-auto text-sm text-slate-300">
                @foreach ($posts as $post)
                    <li><a href="{{ $post->url() }}" class="block py-3 hover:text-brand-400">{{ $post->title() }}</a></li>
                @endforeach
            </ul>
            <a href="{{ lroute('blog.index') }}" class="mt-3 block text-sm font-semibold text-brand-400">{{ __('Xem tất cả bài viết') }} →</a>
        </section>
    </div>
    @if ($tags->isNotEmpty())
        <section class="my-6">
            <h2 class="mb-3 text-lg font-bold">{{ __('Tag') }}</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <a href="{{ lroute('tags.show', $tag) }}" class="rounded-lg bg-ink-700 px-3 py-2 text-sm hover:text-brand-400">#{{ $tag->name }}</a>
                @endforeach
            </div>
        </section>
    @endif
    <section id="games" class="wg-card mt-5 scroll-mt-20">
        <h2 class="mb-4 text-lg font-bold">{{ __('Tất cả game') }} <span class="text-slate-400">{{ $games->count() }}</span></h2>
        <ul class="gap-6 text-sm text-slate-300 sm:columns-2 lg:columns-3 xl:columns-4 [&_a]:block [&_a]:py-1.5 [&_a:hover]:text-brand-400">
            @foreach ($games as $game)
                <li class="break-inside-avoid">
                    <a href="{{ $game->url() }}">{{ $game->name }}</a>
                    @if ($game->leaderboard_enabled)
                        <a href="{{ lroute('leaderboards.show', $game) }}" class="text-brand-400">{{ __('Bảng xếp hạng :game', ['game' => $game->name]) }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>
@endsection
