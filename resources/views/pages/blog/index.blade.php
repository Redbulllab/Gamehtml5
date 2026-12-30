@extends('layouts.app')

@section('title', $selected !== null ? $categories[$selected].' · Blog' : __('Blog game: hướng dẫn, mẹo chơi & top game hay'))
@section('description', __('Hướng dẫn luật chơi, mẹo qua màn khó và danh sách game hay chơi ngay trên trình duyệt – cập nhật thường xuyên từ đội ngũ :site.', ['site' => config('app.name')]))

@push('jsonld')
    {!! jsonld([
        '@type' => 'Blog',
        'name' => config('app.name').' Blog',
        'url' => lroute('blog.index', ['category' => $selected]),
        'inLanguage' => app()->getLocale(),
        'blogPost' => array_map(fn ($p) => ['@type' => 'BlogPosting', 'headline' => $p->title(), 'url' => $p->url(), 'datePublished' => $p->date()?->toDateString()], $posts),
    ]) !!}
@endpush

@section('content')
    <nav class="mb-3 text-xs text-slate-400" aria-label="{{ __('Đường dẫn') }}">
        <a href="{{ lroute('home') }}" class="hover:text-brand-400">{{ __('Trang chủ') }}</a> / <span aria-current="page">Blog</span>
    </nav>
    <header class="mb-6 grid items-center gap-2 md:grid-cols-2">
        <h1 class="text-3xl font-extrabold tracking-tight">{{ __('Blog game') }}</h1>
        <p class="text-sm leading-relaxed text-slate-400">{{ __('Luật chơi, mẹo hay và những danh sách game đáng thử – viết bởi chính đội ngũ làm game của :site.', ['site' => config('app.name')]) }}</p>
    </header>

    @if ($categories)
        <nav aria-label="{{ __('Danh mục blog') }}" class="mb-6 flex flex-wrap gap-2">
            @foreach (['' => __('Tất cả bài viết')] + $categories as $slug => $name)
                @php $active = (string) $selected === (string) $slug; @endphp
                <a href="{{ lroute('blog.index', ['category' => $slug === '' ? null : $slug]) }}"
                   @if ($active) aria-current="page" @endif
                   @class(['wg-chip min-h-9 h-auto max-w-full py-2 text-center wrap-anywhere', 'bg-brand-400 text-black hover:bg-orange-300' => $active])>{{ $name }}</a>
            @endforeach
        </nav>
    @endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($posts as $post)
            @php $featured = $loop->first; @endphp
            <a href="{{ $post->url() }}" @class([
                'group relative isolate overflow-hidden rounded-2xl bg-ink-800 ring-1 ring-white/10 transition hover:ring-brand-400',
                'flex min-h-80 flex-col justify-end p-5 sm:p-8 md:col-span-2 xl:row-span-2' => $featured,
                'flex items-start gap-4 p-4' => !$featured,
            ])>
                @if ($cover = $covers[$post->key] ?? null)
                    <img src="{{ $cover }}" alt="" loading="{{ $featured ? 'eager' : 'lazy' }}"
                         class="{{ $featured ? 'absolute inset-0 -z-20 size-full' : 'size-20 shrink-0 rounded-xl sm:size-24' }} object-cover">
                @endif
                @if ($featured)
                    <span class="absolute inset-0 -z-10 bg-linear-to-t from-black via-black/75 to-black/20"></span>
                    <span class="mb-auto self-start rounded-md bg-brand-400 px-3 py-1 text-xs font-bold text-black">{{ __('Bài mới nhất') }}</span>
                @endif
                <div @class(['mt-10 max-w-xl' => $featured])>
                    <div class="mb-2 text-xs {{ $featured ? 'text-slate-200' : 'text-slate-400' }}">
                        @if ($topic = $categories[$post->get('blog_category')] ?? null)
                            <span class="mb-1 block font-semibold text-brand-400">{{ $topic }}</span>
                        @endif
                        @if ($date = $post->date())<time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat(app()->getLocale() === 'vi' ? 'd/m/Y' : 'M j, Y') }}</time> · @endif
                        {{ __(':n phút đọc', ['n' => $post->readingMinutes()]) }}
                    </div>
                    <h2 class="leading-snug font-bold group-hover:text-brand-400 {{ $featured ? 'text-xl sm:text-3xl' : 'text-sm sm:text-base' }}">{{ $post->title() }}</h2>
                    <p class="mt-2 text-sm {{ $featured ? 'text-slate-200' : 'line-clamp-2 text-slate-400' }}">{{ $post->get('description') }}</p>
                    @if ($featured)<span class="mt-4 block text-sm font-bold text-brand-400">{{ __('Đọc bài') }} →</span>@endif
                </div>
            </a>
        @empty
            <p class="wg-card col-span-full text-slate-400">{{ __('Chưa có bài viết nào.') }}</p>
        @endforelse
    </div>
@endsection
