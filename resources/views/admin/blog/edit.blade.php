@extends('layouts.admin')

@php
    $title = $post ? 'Sửa bài viết' : ($key ? 'Thêm bản dịch' : 'Viết bài mới');
    $params = [$key, $locale];
    $status = $post?->status() ?? 'draft';
    $time = $post?->publishedAt()?->timezone(\App\Models\Game::PUBLICATION_TIMEZONE);
    $selected = session()->hasOldInput() ? old('categories', []) : ($source?->gameCategories() ?? []);
@endphp

@section('title', $title)

@section('content')
    <a href="{{ route('admin.blog.index') }}" class="text-sm text-slate-400 hover:text-white">← Bài viết blog</a>
    <header class="mt-2 mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $title }}</h1>
        @if ($status === 'published')
            <a class="text-sm text-brand-400 hover:underline" href="{{ lroute('blog.show', ['slug' => $post->slug], $locale) }}" target="_blank" rel="noopener">Xem trên website ↗</a>
        @endif
    </header>

    <form method="POST" action="{{ $key ? route('admin.blog.update', $params) : route('admin.blog.store') }}"
          x-data="{ dirty: false }" @input="dirty = true"
          class="grid min-w-0 items-start gap-5 xl:grid-cols-[minmax(0,1fr)_20rem]">
        @csrf
        @if ($key) @method('PUT') @endif
        <input type="hidden" name="revision" value="{{ old('revision', $post?->revision ?? 0) }}">
        <div class="wg-card min-w-0 space-y-5">
            @if ($key)
                <nav aria-label="Bản dịch" @click="if (dirty && $event.target.closest('a') && !confirm('Bạn chưa lưu thay đổi. Vẫn chuyển bản dịch?')) $event.preventDefault()" class="flex flex-wrap items-center gap-2 border-b border-white/10 pb-4 text-sm">
                    @foreach (config('worldgame.locales') as $code => $language)
                        @if ($code === $locale)
                            <span class="wg-chip bg-brand-400/15 text-brand-400" aria-current="page">{{ $language['name'] }}</span>
                        @elseif ($translations->get($code)?->trashed())
                            <a class="wg-chip" href="{{ route('admin.blog.index', ['status' => 'trash', 'q' => $key]) }}">{{ $language['name'] }} · Thùng rác</a>
                        @else
                            <a class="wg-chip" href="{{ route('admin.blog.edit', [$key, $code]) }}">{{ $translations->has($code) ? $language['name'] : ($code === 'vi' ? '+ Bản tiếng Việt' : '+ Bản tiếng Anh') }}</a>
                        @endif
                    @endforeach
                    <span class="ml-auto text-xs wrap-anywhere text-slate-400">Mã bài · {{ $key }}</span>
                </nav>
            @else
                <label class="block">
                    <span class="wg-label">Ngôn ngữ bài viết</span>
                    <select name="locale" class="wg-input sm:max-w-48">
                        @foreach (config('worldgame.locales') as $code => $language)
                            <option value="{{ $code }}" @selected(old('locale', 'vi') === $code)>{{ $language['name'] }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label class="block">
                <span class="wg-label">Tiêu đề bài viết</span>
                <input class="wg-input text-lg! font-semibold" name="title" value="{{ old('title', $post?->meta['title'] ?? '') }}" required maxlength="250">
            </label>
            <label class="block">
                <span class="wg-label">Slug đường dẫn</span>
                <input class="wg-input" name="slug" value="{{ old('slug', $post?->slug) }}" maxlength="160" placeholder="Tự tạo từ tiêu đề">
            </label>
            <label class="block">
                <span class="wg-label">Mô tả SEO</span>
                <textarea class="wg-input" name="description" rows="3" maxlength="500">{{ old('description', $post?->meta['description'] ?? '') }}</textarea>
            </label>
            <div>
                <label for="blog-body" class="wg-label">Nội dung bài viết · Markdown</label>
                <textarea id="blog-body" class="wg-input resize-y font-mono leading-relaxed" name="body" rows="20" maxlength="150000">{{ old('body', $post?->body) }}</textarea>
                @include('admin.partials.markdown-help')
            </div>
            <label class="block">
                <span class="wg-label">Câu hỏi thường gặp · mỗi câu hỏi bắt đầu bằng ###</span>
                <textarea class="wg-input resize-y font-mono leading-relaxed" name="faq" rows="6" maxlength="30000" placeholder="### Câu hỏi?&#10;Câu trả lời.">{{ old('faq', $post?->faq) }}</textarea>
            </label>
        </div>
        <aside class="min-w-0 space-y-5">
            <section class="wg-card space-y-4" x-data="{ status: @js(old('status', $status)) }">
                <h2 class="font-bold">Xuất bản</h2>
                @if ($status === 'published' && $time)
                    <p class="text-xs text-slate-400">Đã đăng lúc {{ $time->format('H:i · d/m/Y') }} (giờ Việt Nam)</p>
                @endif
                <select name="status" aria-label="Trạng thái bài viết" x-model="status" class="wg-input">
                    <option value="draft" @selected(old('status', $status) === 'draft')>Bản nháp</option>
                    <option value="scheduled" @selected(old('status', $status) === 'scheduled')>Lên lịch đăng</option>
                    <option value="published" @selected(old('status', $status) === 'published')>{{ $status === 'published' ? 'Đã xuất bản' : 'Xuất bản ngay' }}</option>
                </select>
                <label x-cloak x-show="status === 'scheduled'" class="block">
                    <span class="wg-label">Ngày giờ đăng · Việt Nam (UTC+7)</span>
                    <input type="datetime-local" name="published_at" class="wg-input min-w-0" :required="status === 'scheduled'"
                           value="{{ old('published_at', $status === 'scheduled' ? $time?->format('Y-m-d\TH:i') : '') }}">
                </label>
                <button class="w-full rounded-lg bg-brand-400 px-4 py-2.5 text-sm font-bold text-black hover:bg-orange-300"
                        x-text="status === 'draft' ? 'Lưu bản nháp' : (status === 'scheduled' ? 'Lưu lịch đăng' : '{{ $status === 'published' ? 'Lưu thay đổi' : 'Xuất bản ngay' }}')">Lưu bài viết</button>
                @if ($post)
                    <button type="submit" form="trash-post" class="block w-full text-sm text-rose-300 hover:underline">Chuyển vào thùng rác</button>
                @endif
            </section>
            <section class="wg-card">
                <div class="mb-3 flex items-center justify-between">
                    <label for="blog-category" class="font-bold">Danh mục blog</label>
                    <a class="text-xs text-brand-400 hover:underline" href="{{ route('admin.blog-categories.index') }}" target="_blank" rel="noopener">Quản lý ↗</a>
                </div>
                <select id="blog-category" name="blog_category" class="wg-input">
                    <option value="">Chưa phân loại</option>
                    @foreach ($blogCategories as $slug => $name)
                        <option value="{{ $slug }}" @selected(old('blog_category', $source?->meta['blog_category'] ?? '') === (string) $slug)>{{ $name }}</option>
                    @endforeach
                </select>
            </section>
            <section class="wg-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-bold">Thể loại game liên quan</h2>
                    <a class="text-xs text-brand-400 hover:underline" href="{{ route('admin.catalog.index') }}" target="_blank" rel="noopener">Quản lý ↗</a>
                </div>
                <div class="flex max-h-48 flex-wrap gap-2 overflow-y-auto">
                    @foreach ($gameCategories as $slug => $name)
                        <label class="flex cursor-pointer items-center gap-1.5 rounded-lg border border-white/10 px-2 py-1.5 text-xs text-slate-300 has-checked:border-brand-400/50 has-checked:bg-brand-400/10 has-checked:text-brand-400">
                            <input class="accent-brand-400" type="checkbox" name="categories[]" value="{{ $slug }}" @checked(in_array((string) $slug, $selected, true))>
                            {{ $name }}
                        </label>
                    @endforeach
                </div>
                <h2 class="border-t border-white/10 pt-4 font-bold">Game liên quan</h2>
                <label class="block">
                    <span class="wg-label">Dùng ảnh bìa của game</span>
                    <input class="wg-input" name="cover" list="game-slugs" maxlength="160" value="{{ old('cover', $source?->meta['cover'] ?? '') }}" placeholder="Slug game">
                </label>
                <datalist id="game-slugs">
                    @foreach ($games as $game)
                        <option value="{{ $game->slug }}">{{ $game->name }}</option>
                    @endforeach
                </datalist>
                <label class="block">
                    <span class="wg-label">Slug game trong bài · cách nhau bằng dấu phẩy</span>
                    <textarea class="wg-input" name="games" rows="5" maxlength="5000">{{ old('games', $source?->meta['games'] ?? '') }}</textarea>
                </label>
            </section>
        </aside>
    </form>
    @if ($post)
        <form id="trash-post" method="POST" action="{{ route('admin.blog.destroy', $params) }}"
              onsubmit="return confirm('Chuyển bản {{ strtoupper($locale) }} vào thùng rác?')">
            @csrf @method('DELETE')
            <input type="hidden" name="revision" value="{{ $post->revision ?? 0 }}">
        </form>
    @endif
@endsection
