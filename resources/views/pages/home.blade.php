@extends('layouts.app')
@use(App\Support\SiteSettings)

@push('jsonld')
    {{-- Schema.org WebSite + ô tìm kiếm trên kết quả Google --}}
    {!! jsonld([
        '@type' => 'WebSite',
        'name' => config('app.name'),
        'alternateName' => config('worldgame.alternate_names'),
        'url' => lroute('home'),
        'inLanguage' => app()->getLocale(),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => ['@type' => 'EntryPoint', 'urlTemplate' => lroute('search').'?q={search_term_string}'],
            'query-input' => 'required name=search_term_string',
        ],
        'publisher' => [
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => config('app.name'),
            'alternateName' => config('worldgame.alternate_names'),
            'url' => url('/'),
            ...\App\Support\SiteSettings::publisherLogo(),
            'contactPoint' => ['@type' => 'ContactPoint', 'contactType' => 'customer support', 'url' => lroute('contact'), 'availableLanguage' => ['en', 'vi']],
        ],
    ]) !!}
@endpush

@php
    // "Game Hành động" / "Action games" – tên đã có chữ game (vd "3D Games", "Game 3D") thì giữ nguyên
    $catTitle = fn ($c) => \Illuminate\Support\Str::contains(mb_strtolower($c->name), 'game') ? $c->name : __('Game :category', ['category' => $c->name]);
@endphp

@section('content')
    <h1 class="sr-only">{{ config('app.name') }} – {{ __('Chơi game miễn phí trên trình duyệt') }}</h1>

    @if ($totalGames > 0 && $categories->isNotEmpty())
        <p class="mb-4 text-sm leading-relaxed text-pretty text-slate-400">{{ __('website.home_definition', ['app' => config('app.name'), 'count' => $totalGames, 'categories' => $categories->count()]) }}</p>
    @endif

    {{-- Thẻ thể loại: cuộn ngang --}}
    @if ($categories->isNotEmpty())
        <nav class="wg-cat-grid" aria-label="{{ __('Thể loại') }}">
            @foreach ($categories as $category)
                <a href="{{ lroute('categories.show', $category) }}" class="wg-cat-card">
                    <span class="wg-cat-icon" aria-hidden="true"><x-category-icon :category="$category" /></span>
                    <span class="wg-cat-name">{{ $category->name }}</span>
                </a>
            @endforeach
        </nav>
    @endif

    {{-- Chọn nhanh theo nhu cầu: chỉ hiện bài tổng hợp đã đăng --}}
    @php
        $pickLabels = ['five-minute-games' => __('Chơi 5 phút'), 'one-hand-mobile-games' => __('Chơi một tay'), 'two-player-games' => __('Chơi 2 người'),
            'tower-defense-games' => __('Thủ thành'), 'tycoon-games' => __('Làm chủ tiệm'), 'stress-smash-games' => __('Đập phá xả stress')];
        $picks = collect(app(\App\Services\Content\ContentRepository::class)->posts())->keyBy('key');
        $picks = collect($pickLabels)->intersectByKeys($picks)->map(fn ($label, $key) => [$label, $picks[$key]->url()]);
    @endphp
    @if ($picks->isNotEmpty())
        <nav class="mt-5 flex flex-wrap items-center gap-2 text-sm" aria-label="{{ __('Chọn game theo nhu cầu') }}">
            <span class="font-semibold text-slate-400">{{ __('Chọn game theo nhu cầu') }}:</span>
            @foreach ($picks as [$label, $url])
                <a href="{{ $url }}" class="rounded-full bg-ink-800 px-3 py-1.5 ring-1 ring-white/10 hover:text-brand-400">{{ $label }}</a>
            @endforeach
        </nav>
    @endif

    <x-game-grid :games="$popular" icon="🔥" :title="__('Đang được chơi nhiều')" :more-url="lroute('games.popular')" :eager="5" featured />

    <x-ad-slot name="home_top" class="mt-8" :min-height="90" />

    <x-game-grid :games="$new" icon="✨" :title="__('Game mới ra mắt')" :more-url="lroute('games.new')" class="mt-10" />

    @foreach ($categoryRows as $row)
        <x-game-grid :games="$row['games']" :category="$row['category']" :title="$catTitle($row['category'])"
                     :more-url="lroute('categories.show', $row['category'])" class="mt-10" />
    @endforeach

    @if ($totalGames === 0)
        <p class="mt-10 text-center text-slate-400">{{ __('Chưa có game nào được xuất bản.') }}</p>
    @else
        @php
            $blog = app(\App\Services\Content\ContentRepository::class);
            $latestPosts = array_slice($blog->posts(), 0, 3);
            $postCovers = $blog->covers($latestPosts);
        @endphp
        @if ($latestPosts)
            <section class="mt-12">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 class="text-lg font-bold tracking-tight sm:text-xl">📰 {{ __('Mẹo & hướng dẫn chơi game') }}</h2>
                    <a href="{{ lroute('blog.index') }}" class="shrink-0 text-sm font-semibold text-brand-400 hover:underline">{{ __('Xem tất cả') }} →</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestPosts as $post)
                        <x-post-card :post="$post" :cover="$postCovers[$post->key] ?? null" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Tiêu đề và lời giới thiệu có thể chỉnh trong Quản trị › Cấu hình website. --}}
        <section aria-labelledby="home-intro" class="mt-12 rounded-2xl bg-linear-to-br from-slate-950 to-slate-800 px-4 py-8 text-center ring-1 ring-white/10 sm:p-8 lg:py-10">
            @php $replace = ['app' => config('app.name'), 'count' => $totalGames] @endphp
            <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold tracking-wide uppercase sm:text-sm">
                <span aria-hidden="true" class="text-lg">🤝</span>
                {{ __('website.home_badge', ['site' => parse_url(config('app.url'), PHP_URL_HOST)]) }}
            </p>
            <h2 id="home-intro" class="mt-4 text-xl font-extrabold text-balance sm:text-2xl lg:text-3xl">
                {{ SiteSettings::text('home_heading', $replace) }}
            </h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-pretty whitespace-pre-line text-slate-300 sm:text-base">{{ SiteSettings::text('home_intro', $replace) }}</p>
            <a href="{{ lroute('games.new') }}" class="mt-5 inline-flex min-h-11 items-center gap-2 rounded-full bg-brand-400 px-6 text-sm font-bold text-ink-900 hover:bg-orange-300 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                {{ __('Khám phá game') }} <span aria-hidden="true">→</span>
            </a>

            <ul class="mt-8 grid gap-3 sm:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                @foreach ([
                    ['🕹️', trans_choice('website.home_games', $totalGames), __('website.home_genres')],
                    ['📱', __('website.home_devices'), __('website.home_mobile')],
                    ['⚡', __('website.home_instant'), __('website.home_guest')],
                    ['🔒', __('website.home_privacy'), __('website.home_cookies')],
                ] as [$icon, $title, $detail])
                    <li class="flex items-center gap-4 rounded-xl bg-white/8 p-4 text-left sm:block sm:p-5 sm:text-center">
                        <span aria-hidden="true" class="block text-3xl sm:mb-4 sm:text-4xl">{{ $icon }}</span>
                        <div>
                            <h3 class="font-bold sm:text-lg">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-pretty text-slate-300 sm:mt-2">{{ $detail }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
