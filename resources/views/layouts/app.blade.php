@php
    use App\Support\Localization;
    $pageNoindex = trim($__env->yieldContent('noindex')) !== '';
    $locale = app()->getLocale();
    $settings = \App\Support\SiteSettings::current();
    $alternates = Localization::alternates();
    // Section dạng chuỗi (section title/description 2 tham số) đã escape sẵn: giải mã 1 lần để khi in ra không bị escape lần 2 (&amp;amp;)
    $section = fn (string $name) => html_entity_decode(trim($__env->yieldContent($name)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $pageTitle = $section('title');
    $fullTitle = $pageTitle ? $pageTitle.' · '.config('app.name') : __('website.title', ['name' => config('app.name')]);
    if (request()->routeIs('home', '*.home') && !empty($settings['title_'.$locale])) {
        $pageTitle = $fullTitle = $settings['title_'.$locale];
    }
    $metaDescription = Str::limit(strip_tags($section('description') ?: ($settings['description_'.$locale] ?? null) ?: __('website.description')), 160, '…', preserveWords: true);
    $canonical = Localization::isLocalizedRoute() ? $alternates[$locale] : url()->current();
    $ogImage = trim($__env->yieldContent('og_image')) ?: (!empty($settings['share_image']) ? asset('storage/'.$settings['share_image']) : asset('images/og-default.png'));
    $adsMeta = \App\Support\Ads::client() ? [
        'client' => \App\Support\Ads::client(),
        'consent' => \App\Support\Ads::consent(),
        'h5' => (bool) config('worldgame.ads.h5_games'),
        'test' => (bool) config('worldgame.ads.test_mode'),
    ] : null;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">

    {{-- Open Graph / Twitter: chia sẻ Facebook, Zalo, Messenger, X --}}
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle ?: $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="{{ config("worldgame.locales.{$locale}.og") }}">
    @foreach (config('worldgame.locales') as $code => $info)
        @if ($code !== $locale)<meta property="og:locale:alternate" content="{{ $info['og'] }}">@endif
    @endforeach
    <meta name="twitter:card" content="summary_large_image">
    {{-- Xác minh Google Search Console / Bing Webmaster (GOOGLE_SITE_VERIFICATION, BING_SITE_VERIFICATION trong .env) --}}
    @if ($v = config('worldgame.seo.google_verification'))<meta name="google-site-verification" content="{{ $v }}">@endif
    @if ($v = config('worldgame.seo.bing_verification'))<meta name="msvalidate.01" content="{{ $v }}">@endif
    {{-- Xác minh website với AdSense (mã quảng cáo chỉ tải SAU khi người dùng đồng ý cookie nên Google cần thẻ này) --}}
    @if ($v = config('worldgame.ads.adsense_client'))<meta name="google-adsense-account" content="{{ $v }}">@endif
    @if ($adsMeta)<meta name="wg-ads" content="{{ json_encode($adsMeta) }}">@endif
    <x-favicon />
    {{-- Ứng dụng (PWA): "Thêm vào Màn hình chính" – mở không có thanh trình duyệt --}}
    <link rel="manifest" href="{{ route('manifest', ['lang' => $locale, 'v' => \App\Support\SiteSettings::iconVersion()]) }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    @if ($pageNoindex || !empty($settings['hide_from_search']))
        <meta name="robots" content="noindex, follow">
    @elseif (Localization::isLocalizedRoute())
        {{-- Không có thẻ này Google vẫn hiểu là index, follow; thêm để cho phép ảnh lớn / đoạn trích dài trên kết quả tìm kiếm & Discover --}}
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    @endif
    @unless ($pageNoindex)
        <link rel="canonical" href="{{ $canonical }}">
        @if (Localization::isLocalizedRoute())
            @php $hreflang = array_intersect_key($alternates, array_flip(request()->attributes->get('wg.translated', array_keys($alternates)))); @endphp
            @foreach ($hreflang as $code => $url)
                <link rel="alternate" hreflang="{{ $code }}" href="{{ $url }}">
            @endforeach
            <link rel="alternate" hreflang="x-default" href="{{ $hreflang[Localization::default()] ?? $canonical }}">
        @endif
    @endunless
    <meta name="theme-color" content="#0a0a0a">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    {!! $settings['header'] ?? '' !!}
</head>
<body x-data="{ nav: false }" x-on:keydown.escape.window="nav = false"
      class="min-h-screen bg-ink-900 font-sans text-slate-100 antialiased lg:pl-56">
    <header class="sticky top-0 z-40 border-b border-white/10 bg-ink-800/95 backdrop-blur lg:-ml-56">
        <div class="flex items-center gap-3 px-3 py-2 max-[28rem]:gap-1 max-[28rem]:px-2 sm:px-4">
            <button type="button" x-on:click="nav = !nav" class="grid size-9 shrink-0 place-items-center rounded-lg text-slate-300 hover:bg-white/5 lg:hidden"
                    :aria-expanded="nav" aria-controls="site-nav" aria-label="{{ __('Danh mục') }}">
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <a href="{{ lroute('home') }}" class="flex shrink-0 items-center lg:w-48" aria-label="{{ config('app.name') }}">
                <x-brand-image class="h-8 w-auto max-w-[28vw] max-[28rem]:max-w-[22vw] sm:h-10 sm:max-w-44" />
            </a>

            {{-- Tìm kiếm có gợi ý --}}
            <form x-data="searchBox('{{ route('search.suggest') }}', '{{ $locale }}')" action="{{ lroute('search') }}" method="GET"
                  class="relative mx-auto w-full min-w-0 max-w-xl max-sm:focus-within:absolute max-sm:focus-within:inset-x-2 max-sm:focus-within:z-10 max-sm:focus-within:w-auto max-sm:focus-within:bg-ink-800" x-on:click.outside="open = false" role="search">
                <input type="search" name="q" value="{{ request()->routeIs('search', '*.search') ? request('q') : '' }}"
                       x-model="q" x-on:input.debounce.250ms="fetch()" x-on:focus="open = items.length > 0"
                       x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)" x-on:keydown.enter="go($event)" x-on:keydown.escape="open = false; $el.blur()"
                       placeholder="{{ __('Tìm game…') }}" autocomplete="off" aria-label="{{ __('Tìm game') }}"
                       class="h-10 w-full rounded-full bg-white/10 pr-4 pl-11 max-[28rem]:pr-1 max-[28rem]:pl-8 text-sm max-md:text-ellipsis placeholder:text-slate-400 transition hover:bg-white/15 focus:bg-white/15 focus:ring-2 focus:ring-brand-400/60 focus:outline-none max-sm:focus:bg-ink-700 max-sm:focus:text-base sm:h-11 sm:text-[15px] [&::-webkit-search-cancel-button]:hidden">
                <svg class="pointer-events-none absolute top-1/2 left-4 size-[18px] max-[28rem]:left-2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <ul x-show="open" x-cloak class="absolute inset-x-0 top-full mt-2 overflow-hidden rounded-xl border border-white/10 bg-ink-800 shadow-2xl">
                    <template x-for="(item, i) in items" :key="item.url">
                        <li><a :href="item.url" class="flex items-center gap-3 px-3 py-2 text-sm hover:bg-white/5" :class="i === active && 'bg-white/10'">
                            <span class="size-9 shrink-0 overflow-hidden rounded-md bg-ink-700">
                                <img x-show="item.thumbnail" :src="item.thumbnail" alt="" class="size-full object-cover">
                            </span>
                            <span x-text="item.name"></span>
                        </a></li>
                    </template>
                </ul>
            </form>

            <div class="flex shrink-0 items-center gap-2 text-sm">
                {{-- Game yêu thích: khách bấm thì mở popup đăng nhập --}}
                <a href="{{ auth()->check() ? route('account.favorites') : route('login', ['redirect' => route('account.favorites')]) }}"
                   @guest x-data x-on:click.prevent="$dispatch('wg:login')" @endguest
                   @class(['wg-chip sm:h-11 sm:min-w-11', 'bg-white/20!' => request()->routeIs('account.favorites')])
                   aria-label="{{ __('Game yêu thích') }}" title="{{ __('Game yêu thích') }}">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5s-7.5-4.6-9.3-9.2C1.5 8 3.6 4.5 7.2 4.5c2 0 3.6 1.1 4.8 2.8 1.2-1.7 2.8-2.8 4.8-2.8 3.6 0 5.7 3.5 4.5 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg>
                </a>

                {{-- Chuyển ngôn ngữ --}}
                <div x-data="{ open: false }" class="relative hidden sm:block" x-on:click.outside="open = false">
                    <button type="button" x-on:click="open = !open" :aria-expanded="open" aria-label="{{ __('Ngôn ngữ') }}"
                            class="wg-chip h-11 px-3.5 uppercase">
                        <svg class="size-5 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3z"/></svg>
                        {{ $locale }}
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-44 overflow-hidden rounded-2xl border border-white/10 bg-ink-800 p-1.5 shadow-2xl">
                        @foreach (config('worldgame.locales') as $code => $info)
                            <a href="{{ $alternates[$code] }}" hreflang="{{ $code }}" @class(['flex items-center justify-between rounded-xl px-3 py-2 hover:bg-white/5', 'text-brand-400' => $code === $locale])>
                                {{ $info['name'] }}<span class="text-xs font-semibold text-slate-500 uppercase">{{ $code }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                @auth
                    @php $viewer = auth()->user(); @endphp
                    <div x-data>
                        <button type="button" x-on:click="$refs.profile.showModal()" class="wg-chip size-10 p-0.5 sm:size-11" aria-label="{{ $viewer->name }}" aria-haspopup="dialog" aria-controls="account-panel">
                            <img src="{{ $viewer->avatarUrl() }}" alt="" class="size-full rounded-full object-cover" width="40" height="40">
                        </button>
                        <dialog id="account-panel" x-ref="profile" x-on:click.self="$el.close()" aria-labelledby="account-name"
                                class="fixed inset-auto top-16 right-2 max-h-[calc(100dvh-5rem)] w-96 max-w-[calc(100vw-1rem)] overscroll-contain rounded-2xl bg-ink-800 text-slate-100 shadow-2xl ring-1 ring-white/10 backdrop:bg-black/65 sm:top-18 sm:right-4">
                            <div class="bg-linear-to-b from-brand-400/15 to-transparent px-5 pt-8 pb-5 text-center">
                                <button type="button" autofocus x-on:click="$refs.profile.close()" aria-label="{{ __('Đóng') }}" class="wg-chip absolute top-3 right-3 text-xl">×</button>
                                <img src="{{ $viewer->avatarUrl() }}" alt="" class="mx-auto size-20 rounded-full object-cover ring-4 ring-white/15" width="80" height="80">
                                <div id="account-name" class="mt-4 truncate text-xl font-bold">{{ $viewer->name }}</div>
                                <p class="truncate text-slate-400">{{ '@'.$viewer->username }}</p>
                                <a href="{{ $viewer->profileUrl() }}" class="mt-5 block rounded-full bg-brand-400 py-3 font-bold text-black hover:brightness-110">{{ __('Hồ sơ của tôi') }} →</a>
                            </div>
                            <div class="bg-white/5 px-5 py-4 font-semibold">
                                <span class="float-right text-brand-400">{{ number_format($viewer->xp) }} XP</span>
                                {{ __('Cấp :level', ['level' => $viewer->level]) }}
                                <progress class="mt-2 block h-2 w-full appearance-none overflow-hidden rounded-full bg-white/10 [&::-webkit-progress-bar]:bg-transparent [&::-webkit-progress-value]:bg-brand-400 [&::-moz-progress-bar]:bg-brand-400" max="100" value="{{ $viewer->levelProgress() }}" aria-label="XP"></progress>
                            </div>
                            <div class="grid p-3 font-medium [&_a]:rounded-xl [&_a]:p-3 [&_a:hover]:bg-white/5">
                                <a href="{{ route('account.edit') }}"><span class="float-right text-slate-400">→</span>{{ __('Cài đặt') }}</a>
                                @if ($viewer->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"><span class="float-right text-slate-400">↗</span>{{ __('Quản trị') }}</a>
                                @endif
                                <a href="{{ lroute('contact') }}"><span class="float-right text-slate-400">→</span>{{ __('Liên hệ') }}</a>
                                <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-white/10 pt-2">@csrf
                                    <button class="w-full rounded-xl p-3 text-left text-rose-300 hover:bg-rose-500/10">{{ __('Đăng xuất') }}</button>
                                </form>
                            </div>
                        </dialog>
                    </div>
                @else
                    {{-- Có JS: mở popup; không có JS: sang trang đăng nhập --}}
                    <a href="{{ route('login', ['redirect' => url()->current()]) }}" x-data x-on:click.prevent="$dispatch('wg:login')"
                       class="flex h-10 items-center rounded-full bg-brand-400 px-4 max-[28rem]:px-2 max-[28rem]:text-xs font-bold whitespace-nowrap text-ink-900 transition hover:brightness-110 sm:h-11 sm:px-5">{{ __('Đăng nhập') }}</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Danh mục dọc: cố định bên trái trên máy tính, ngăn kéo trên điện thoại --}}
    <div x-show="nav" x-cloak x-on:click="nav = false" class="fixed inset-0 z-40 bg-black/60 lg:hidden" aria-hidden="true"></div>
    <nav id="site-nav" aria-label="{{ __('Danh mục') }}"
         class="fixed top-0 bottom-0 left-0 z-50 w-56 -translate-x-full overflow-y-auto border-r border-white/10 bg-ink-800 px-2 py-3 text-sm transition-transform [scrollbar-width:thin] lg:top-[61px] lg:z-30 lg:translate-x-0"
         :class="nav && 'translate-x-0!'">
        @php
            $navLink = 'flex items-center gap-3 rounded-lg px-3 py-2 font-semibold text-slate-300 hover:bg-white/5 hover:text-white';
            $navActive = 'bg-brand-500/15 text-white';
        @endphp
        <ul class="space-y-0.5">
            @foreach ([
                ['home', '🏠', __('Trang chủ')],
                ['games.new', '✨', __('Game mới')],
                ['games.popular', '🔥', __('Chơi nhiều')],
                ['leaderboards.index', '🏆', __('Bảng xếp hạng')],
                ['blog.index', '📰', 'Blog'],
            ] as [$route, $icon, $label])
                <li><a href="{{ lroute($route) }}" @class([$navLink, $navActive => request()->routeIs($route, '*.'.$route)])><span class="w-5 text-center" aria-hidden="true">{{ $icon }}</span>{{ $label }}</a></li>
            @endforeach
        </ul>
        @if ($navCategories->isNotEmpty())
            <div class="mt-3 border-t border-white/10 px-3 pt-3 pb-1 text-xs font-bold tracking-wide text-slate-500 uppercase">{{ __('Thể loại') }}</div>
            <ul class="space-y-0.5">
                @foreach ($navCategories as $navCategory)
                    <li><a href="{{ lroute('categories.show', $navCategory) }}" @class([$navLink, $navActive => request()->route('category')?->is($navCategory)])><span class="w-5 text-center" aria-hidden="true"><x-category-icon :category="$navCategory" /></span>{{ $navCategory->name }}</a></li>
                @endforeach
            </ul>
        @endif
        {{-- Điện thoại: ngôn ngữ (header không đủ chỗ) --}}
        <div class="mt-3 flex items-center gap-2 border-t border-white/10 px-3 pt-3 sm:hidden">
            @foreach (config('worldgame.locales') as $code => $info)
                <a href="{{ $alternates[$code] }}" hreflang="{{ $code }}" @class(['rounded-md px-2 py-1 font-semibold uppercase', $code === $locale ? 'bg-brand-500/15 text-white' : 'text-slate-400'])>{{ $code }}</a>
            @endforeach
        </div>
    </nav>

    <main class="wg-page-main mx-auto w-full @yield('main_width', 'max-w-7xl') py-5">
        @if (session('status') && ! request()->routeIs('login', 'register', 'password.*', 'verification.*', 'account.*'))
            {{-- Các trang trên tự hiện thông báo trong khung của mình --}}
            <div class="mb-4 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="mt-10 border-t border-white/10 bg-ink-800 text-sm text-slate-400">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-6 md:flex-row md:items-center md:justify-between">
            <p>© {{ date('Y') }} {{ config('app.name') }} · {{ __('Game HTML5 tự phát triển, chơi miễn phí ngay trên trình duyệt.') }}</p>
            <ul class="flex flex-wrap gap-x-4 gap-y-1">
                <li><a href="{{ lroute('about') }}" class="hover:text-white">{{ __('Giới thiệu') }}</a></li>
                <li><a href="{{ lroute('contact') }}" class="hover:text-white">{{ __('Liên hệ') }}</a></li>
                <li><a href="{{ lroute('privacy') }}" class="hover:text-white">{{ __('Chính sách bảo mật') }}</a></li>
                <li><a href="{{ lroute('terms') }}" class="hover:text-white">{{ __('Điều khoản sử dụng') }}</a></li>
                <li><a href="{{ lroute('sitemap.page') }}" class="hover:text-white">{{ __('Sơ đồ trang web') }}</a></li>
                <li><button type="button" x-data x-on:click="$dispatch('wg:cookie-settings')" class="hover:text-white">{{ __('Cài đặt cookie') }}</button></li>
            </ul>
        </div>
    </footer>
    @guest
        @unless (request()->routeIs('login', 'register', 'password.*'))
            @include('auth.partials.login-modal')
        @endunless
    @endguest
    <x-cookie-consent />
    @stack('jsonld')
    @stack('scripts')
    {!! $settings['footer'] ?? '' !!}
</body>
</html>
