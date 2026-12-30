@extends('layouts.admin')

@section('title', 'Danh mục website')

@section('content')
    <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Danh mục website</h1>
        <a href="{{ route('admin.catalog.index', ['category' => 'category-new']) }}#category-new" class="wg-chip">+ Thêm thể loại game</a>
    </header>
    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_19rem]">
        <section class="min-w-0">
            <nav aria-label="Vị trí liên kết" class="mb-4 flex gap-6 border-b border-white/10 text-sm">
                @foreach (\App\Support\SiteNavigation::SECTIONS as $code => $name)
                    <a href="{{ route('admin.navigation.index', ['section' => $code]) }}" @if($section === $code) aria-current="page" @endif
                       @class(['border-b-2 pb-3 font-semibold', $section === $code ? 'border-brand-400' : 'border-transparent text-slate-400 hover:text-white'])>{{ $name }}</a>
                @endforeach
            </nav>
            <div class="space-y-2">
                @foreach ($items->put('new', []) as $id => $item)
                    @php
                        $new = $id === 'new';
                        $failed = $errors->any() && old('item', 'new') === $id;
                        $value = fn ($field, $default = '') => $failed ? old($field) : ($item[$field] ?? $default);
                    @endphp
                    <details class="group rounded-xl border border-white/10 bg-ink-800" @if($failed) open @endif>
                        <summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-4 text-sm hover:bg-white/[0.025] [&::-webkit-details-marker]:hidden">
                            @if ($new)
                                <span class="font-semibold text-brand-400">+ Thêm liên kết</span>
                            @else
                                <span class="w-6 shrink-0 text-center text-xs text-slate-400 tabular-nums">{{ $item['sort_order'] }}</span>
                                @if ($item['icon'])<span class="text-lg" aria-hidden="true">{{ $item['icon'] }}</span>@endif
                                <div class="min-w-0 flex-1">
                                    <span class="block truncate font-semibold">{{ $item['label_vi'] }}</span>
                                    <span class="block truncate text-xs text-slate-400">{{ $item['label_en'] }}</span>
                                </div>
                                <span @class(['rounded-full px-2.5 py-1 text-xs', $item['visible'] ? 'bg-emerald-400/10 text-emerald-300' : 'bg-white/10 text-slate-400'])>{{ $item['visible'] ? 'Đang hiện' : 'Đã ẩn' }}</span>
                            @endif
                            <svg class="ml-auto size-4 shrink-0 text-slate-400 group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4z"/></svg>
                        </summary>
                        <form method="POST" action="{{ route('admin.navigation.save') }}" class="space-y-4 border-t border-white/10 p-4">
                            @csrf
                            <input type="hidden" name="section" value="{{ $section }}">
                            @unless ($new)<input type="hidden" name="item" value="{{ $id }}">@endunless
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach (['vi' => 'Tiếng Việt', 'en' => 'English'] as $locale => $language)
                                    <div>
                                        <label class="block">
                                            <span class="wg-label">Tên · {{ $language }}</span>
                                            <input class="wg-input" name="label_{{ $locale }}" required maxlength="80" value="{{ $value('label_'.$locale) }}">
                                        </label>
                                        @if (isset($item['route']))
                                            <a class="mt-2 block text-xs text-brand-400 hover:underline" target="_blank" rel="noopener" href="{{ lroute($item['route'], [], $locale) }}">{{ lroute($item['route'], [], $locale, false) }} ↗</a>
                                        @else
                                            <label class="mt-3 block">
                                                <span class="wg-label">Đường dẫn · {{ $language }}</span>
                                                <input class="wg-input" name="path_{{ $locale }}" required maxlength="500" value="{{ $value('path_'.$locale) }}" placeholder="{{ $locale === 'vi' ? '/vi/blog' : '/blog' }}">
                                            </label>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex flex-wrap items-end gap-4">
                                @if ($section === 'main')
                                    <label class="w-24"><span class="wg-label">Biểu tượng</span><input class="wg-input" name="icon" maxlength="20" value="{{ $value('icon') }}"></label>
                                @endif
                                <label class="w-24"><span class="wg-label">Thứ tự</span><input class="wg-input" type="number" name="sort_order" required min="0" max="999" value="{{ $value('sort_order', 100) }}"></label>
                                <input type="hidden" name="visible" value="0">
                                <label class="flex items-center gap-2 py-2 text-sm">
                                    <input class="size-4 accent-brand-400" type="checkbox" name="visible" value="1" @checked($value('visible', true))> Hiển thị
                                </label>
                                <div class="ml-auto flex items-center gap-4 text-sm">
                                    @if (! $new && ! isset($item['route']))
                                        <button form="delete-{{ $id }}" class="text-rose-300">Xóa liên kết</button>
                                    @endif
                                    <button class="rounded-lg bg-brand-400 px-4 py-2 font-bold text-black hover:bg-orange-300">{{ $new ? 'Thêm liên kết' : 'Lưu thay đổi' }}</button>
                                </div>
                            </div>
                        </form>
                        @if (! $new && ! isset($item['route']))
                            <form method="POST" id="delete-{{ $id }}" action="{{ route('admin.navigation.destroy', $id) }}" onsubmit="return confirm('Xóa liên kết này?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="section" value="{{ $section }}">
                            </form>
                        @endif
                    </details>
                @endforeach
            </div>
        </section>
        <aside class="wg-card">
            <h2 class="font-bold">Thể loại game</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400">Menu hiển thị các thể loại đang bật và có game đã xuất bản. Chọn một thể loại để sửa.</p>
            <ul class="mt-3 divide-y divide-white/5 text-sm">
                @foreach ($categories as $category)
                    @php $target = 'category-'.$category->id; @endphp
                    <li>
                        <a class="flex items-center gap-2 py-2.5 hover:text-brand-400" href="{{ route('admin.catalog.index', ['category' => $target]) }}#{{ $target }}">
                            <x-category-icon :category="$category" />
                            <span class="min-w-0 flex-1 truncate">{{ $category->getTranslation('name', 'vi') }}</span>
                            <span class="text-xs text-slate-400">{{ $category->is_active && $category->games_count ? $category->games_count.' game' : 'Ẩn' }}</span>
                            <span aria-hidden="true">›</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
@endsection
