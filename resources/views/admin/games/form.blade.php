@extends('layouts.admin')
@use(App\Models\Game)
@use(App\Enums\GameStatus)

@php
    $editing = $game->exists;
    $ranked = (bool) old('leaderboard_enabled', $game->leaderboard_enabled);
    $embedded = filled(old('embed_url', $game->embed_url));
    $import ??= null;
    $scheduled = $game->status === GameStatus::Scheduled;
    $scheduleTime = $scheduled ? $game->published_at?->timezone(Game::PUBLICATION_TIMEZONE) : null;
    $publication = old('status', $scheduleTime?->lte(now()) ? 'published' : $game->status->value);
    $t = fn ($field, $locale) => old("{$field}_{$locale}", $editing || $import ? $game->getTranslation($field, $locale, false) : '');
    $input = 'wg-input mt-1.5';
    $file = 'mt-3 block w-full text-sm file:mr-3 file:rounded-lg file:bg-white/10 file:px-3 file:py-2';
    $label = 'text-sm font-medium text-slate-300';
    $activeTab = match (true) {
        $errors->hasAny(['name_vi', 'slug', 'description_vi', 'instructions_vi', 'meta_title_vi', 'meta_description_vi']) => 'vi',
        $errors->has('*_en') => 'en',
        $errors->hasAny(['categories*', 'primary_category', 'tags*', 'orientation', 'aspect_*', 'score_*']) => 'meta',
        $errors->hasAny(['thumbnail', 'screenshots*', 'preview_video', 'video_url']) => 'media',
        default => 'vi',
    };
@endphp

@section('title', $editing ? 'Sửa: '.$game->getTranslation('name', 'vi') : 'Thêm game')

@section('content')
    <a href="{{ route('admin.games.index') }}" class="text-sm text-slate-400 hover:text-brand-400">← Danh sách game</a>
    <header class="mt-3 mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-extrabold tracking-tight wrap-anywhere sm:text-3xl">{{ $editing ? 'Sửa game · '.$game->getTranslation('name', 'vi') : 'Thêm game mới' }}</h1>
        @if ($editing)
            <a href="{{ route('admin.games.versions.index', $game->id) }}" class="wg-chip">Phiên bản →</a>
        @endif
    </header>

    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.games.update', $game->id) : route('admin.games.store') }}"
          x-data="{ tab: @js($activeTab), ranked: @js($ranked), embedded: @js($embedded) }"
          x-on:invalid.capture="
              if (!$event.target.offsetWidth) {
                  $event.preventDefault()
                  if ($event.target === $el.querySelector('input:invalid, textarea:invalid, select:invalid')) {
                      tab = $event.target.closest('[data-tab]').dataset.tab
                      $nextTick(() => $event.target.reportValidity())
                  }
              }"
          class="grid items-start gap-5 accent-brand-400 xl:grid-cols-[minmax(0,1fr)_21rem]">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="min-w-0 space-y-4">
            @if ($import)
                <input type="hidden" name="import_token" value="{{ $import['token'] }}">
                <section class="wg-card space-y-4 wrap-anywhere ring-emerald-400/30">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-semibold">Thông tin từ ZIP</h2>
                        <span class="text-xs text-slate-400">{{ $import['file_name'] }}@if ($import['version']) · phiên bản {{ $import['version'] }}@endif</span>
                    </div>
                    <p class="text-sm text-slate-300">Kiểm tra tên, bổ sung thông tin và chọn danh mục trước khi tạo game. GameHot sẽ tự kích hoạt phiên bản đầu tiên sau khi xử lý ZIP thành công.</p>

                    @if ($import['warnings'])
                        <ul class="list-inside list-disc rounded-lg bg-amber-500/10 px-4 py-2 text-sm text-amber-300">
                            @foreach ($import['warnings'] as $w)<li>{{ $w }}</li>@endforeach
                        </ul>
                    @endif

                    @if ($import['new_tags'])
                        <div class="rounded-lg bg-ink-900 p-3">
                            <div class="text-sm font-medium">Chọn tag mới để tạo</div>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($import['new_tags'] as $tag)
                                    <label class="flex items-center gap-1.5 rounded-full bg-ink-800 px-3 py-1 text-sm">
                                        <input type="checkbox" name="import_new_tags[]" value="{{ $tag['slug'] }}" @checked(in_array($tag['slug'], old('import_new_tags', array_column($import['new_tags'], 'slug'))))>
                                        {{ $tag['vi'] }} <span class="text-xs text-slate-400">({{ $tag['slug'] }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if ($import['preview_video_url'] ?? null)
                        <div class="flex flex-wrap items-center gap-3 rounded-lg bg-ink-900 p-3 text-sm">
                            <video src="{{ $import['preview_video_url'] }}" muted loop autoplay playsinline class="h-20 max-w-full rounded-md ring-2 ring-emerald-500/60"></video>
                            <input type="hidden" name="import_preview_video" value="0">
                            <label class="flex items-center gap-2"><input type="checkbox" name="import_preview_video" value="1" @checked(old('import_preview_video', true))> Dùng video xem trước trong ZIP (phát khi rê chuột vào game)</label>
                        </div>
                    @endif
                    @if ($import['thumbnail_url'] || $import['screenshot_urls'])
                        <div class="rounded-lg bg-ink-900 p-3">
                            <div class="flex flex-wrap items-end gap-2">
                                @if ($import['thumbnail_url'])<img src="{{ $import['thumbnail_url'] }}" alt="Ảnh bìa" class="h-20 max-w-full rounded-md ring-2 ring-emerald-500/60">@endif
                                @foreach ($import['screenshot_urls'] as $url)<img src="{{ $url }}" alt="" class="h-14 max-w-full rounded-md">@endforeach
                            </div>
                            <div class="mt-2 flex flex-wrap gap-4 text-sm">
                                <input type="hidden" name="import_thumbnail" value="0">
                                <input type="hidden" name="import_screenshots" value="0">
                                @if ($import['thumbnail_url'])<label class="flex items-center gap-2"><input type="checkbox" name="import_thumbnail" value="1" @checked(old('import_thumbnail', true))> Dùng ảnh bìa trong ZIP</label>@endif
                                @if ($import['screenshot_urls'])<label class="flex items-center gap-2"><input type="checkbox" name="import_screenshots" value="1" @checked(old('import_screenshots', true))> Dùng {{ count($import['screenshot_urls']) }} ảnh chụp</label>@endif
                            </div>
                        </div>
                    @endif
                </section>
            @endif
            <nav aria-label="Chỉnh sửa game" class="grid grid-cols-2 gap-1 rounded-xl bg-ink-800 p-1.5 text-sm sm:flex">
                @foreach (['vi' => 'Tiếng Việt', 'en' => 'English', 'meta' => 'Phân loại & hiển thị', 'media' => 'Ảnh & video'] as $key => $text)
                    <button type="button" x-on:click="tab = '{{ $key }}'" :aria-pressed="tab === '{{ $key }}'"
                            class="grow rounded-lg px-2 py-2.5 font-semibold text-slate-300 hover:bg-white/5 aria-pressed:bg-brand-400/15 aria-pressed:text-brand-400">{{ $text }}</button>
                @endforeach
            </nav>

            @foreach (['vi' => 'Tiếng Việt', 'en' => 'English'] as $loc => $locName)
                <section x-show="tab === '{{ $loc }}'" data-tab="{{ $loc }}" @if ($activeTab !== $loc) x-cloak @endif class="wg-card space-y-4">
                    <h2 class="text-lg font-bold">Nội dung · {{ $locName }}</h2>
                    <div class="grid gap-4 {{ $loc === 'vi' ? 'sm:grid-cols-2' : '' }}">
                        <label class="{{ $label }}">Tên game @if ($loc === 'vi')<span class="text-rose-400">*</span>@endif
                            <input name="name_{{ $loc }}" value="{{ $t('name', $loc) }}" maxlength="120" @required($loc === 'vi') class="{{ $input }}">
                            @if ($loc === 'en')<span class="mt-1 block text-xs text-slate-400">Để trống sẽ dùng tên tiếng Việt.</span>@endif
                        </label>
                        @if ($loc === 'vi')
                            <label class="{{ $label }}">Slug (URL)
                                <input name="slug" value="{{ old('slug', $game->slug) }}" maxlength="120" placeholder="Tự tạo từ tên nếu để trống" class="{{ $input }}">
                                <span class="mt-1 block text-xs wrap-anywhere text-slate-400">{{ url('/game') }}/{{ old('slug', $game->slug) ?: 'slug' }}</span>
                            </label>
                        @endif
                    </div>
                    @foreach (['description' => 'Mô tả', 'instructions' => 'Hướng dẫn chơi'] as $field => $title)
                        <label class="block {{ $label }}">{{ $title }}
                            <textarea name="{{ $field }}_{{ $loc }}" rows="{{ $field === 'description' ? 4 : 3 }}" class="{{ $input }}">{{ $t($field, $loc) }}</textarea>
                        </label>
                    @endforeach
                    <fieldset class="grid gap-4 border-t border-white/10 sm:grid-cols-2">
                        <legend class="mb-3 pr-3 font-bold">SEO</legend>
                        <label class="{{ $label }}">Tiêu đề SEO <span class="text-xs text-slate-400">· tối đa 70 ký tự</span>
                            <input name="meta_title_{{ $loc }}" value="{{ $t('meta_title', $loc) }}" maxlength="70" placeholder="Tự tạo từ tên game" class="{{ $input }}">
                        </label>
                        <label class="{{ $label }}">Mô tả SEO <span class="text-xs text-slate-400">· tối đa 170 ký tự</span>
                            <input name="meta_description_{{ $loc }}" value="{{ $t('meta_description', $loc) }}" maxlength="170" placeholder="Dùng mô tả game" class="{{ $input }}">
                        </label>
                    </fieldset>
                </section>
            @endforeach

            {{-- Phân loại & hiển thị --}}
            <section x-show="tab === 'meta'" x-cloak data-tab="meta" class="wg-card space-y-5">
                <div>
                    <div class="{{ $label }}">Danh mục <span class="text-rose-400">*</span> <span class="text-xs text-slate-400">Chọn ô vuông để thêm danh mục và ô tròn để đặt danh mục chính cho breadcrumb và SEO.</span></div>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2 2xl:grid-cols-3">
                        @foreach ($categories as $category)
                            <div class="flex items-center gap-2 rounded-lg bg-ink-900 px-3 py-2 text-sm">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" id="cat-{{ $category->id }}" @checked(in_array($category->id, $selectedCategories))>
                                <label for="cat-{{ $category->id }}" class="flex-1"><x-category-icon :category="$category" /> {{ $category->getTranslation('name', 'vi') }}</label>
                                <input type="radio" name="primary_category" value="{{ $category->id }}" aria-label="Danh mục chính {{ $category->getTranslation('name', 'vi') }}" title="Danh mục chính" @checked($primaryCategory === $category->id)>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <div class="{{ $label }}">Tag</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <label class="flex items-center gap-1.5 rounded-full bg-ink-900 px-3 py-1 text-sm">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))> {{ $tag->getTranslation('name', 'vi') }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="game-orientation" class="{{ $label }}">Hướng màn hình</label>
                        <select id="game-orientation" name="orientation" class="{{ $input }}">
                            @foreach (['landscape' => 'Ngang', 'portrait' => 'Dọc', 'any' => 'Cả hai'] as $k => $v)
                                <option value="{{ $k }}" @selected(old('orientation', $game->orientation?->value) === $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <span class="{{ $label }}">Tỉ lệ khung (rộng × cao)</span>
                        <div class="mt-1 flex items-center gap-2">
                            <input type="number" aria-label="Chiều rộng" name="aspect_width" min="1" max="32" value="{{ old('aspect_width', $game->aspect_width) }}" class="{{ $input }} mt-0!">
                            <span>:</span>
                            <input type="number" aria-label="Chiều cao" name="aspect_height" min="1" max="32" value="{{ old('aspect_height', $game->aspect_height) }}" class="{{ $input }} mt-0!">
                        </div>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-4 text-sm">
                    <label x-show="!embedded" class="flex items-center gap-2">
                        <input type="checkbox" name="leaderboard_enabled" value="1" x-model="ranked" :disabled="embedded"
                               aria-controls="score-settings" :aria-expanded="ranked" @checked($ranked)>
                        Bật bảng xếp hạng
                    </label>
                    <p x-show="embedded" class="text-slate-400">Game nhúng qua URL không hỗ trợ bảng xếp hạng GameHot.</p>
                </div>
                <fieldset id="score-settings" x-show="ranked && !embedded" :disabled="!ranked || embedded"
                          class="grid gap-4 md:grid-cols-2">
                    <legend class="sr-only">Cài đặt điểm và chống gian lận</legend>
                    <div>
                        <label for="game-score_sort" class="{{ $label }}">Thứ tự điểm</label>
                        <select id="game-score_sort" name="score_sort" class="{{ $input }}">
                            <option value="desc" @selected(old('score_sort', $game->score_sort?->value) === 'desc')>Cao là tốt (điểm số)</option>
                            <option value="asc" @selected(old('score_sort', $game->score_sort?->value) === 'asc')>Thấp là tốt (đua thời gian)</option>
                        </select>
                    </div>
                    <div>
                        <label for="game-score_format" class="{{ $label }}">Định dạng hiển thị</label>
                        <select id="game-score_format" name="score_format" class="{{ $input }}">
                            <option value="number" @selected(old('score_format', $game->score_format?->value) === 'number')>Số (1.234)</option>
                            <option value="time_ms" @selected(old('score_format', $game->score_format?->value) === 'time_ms')>Thời gian, game gửi mili giây (1:23.456)</option>
                        </select>
                    </div>
                    <div>
                        <label for="game-score_min_seconds" class="{{ $label }}">Thời gian chơi tối thiểu (giây)</label>
                        <input id="game-score_min_seconds" type="number" name="score_min_seconds" min="0" max="3600" value="{{ old('score_min_seconds', $game->score_min_seconds) }}" class="{{ $input }}">
                        <p class="mt-1 text-xs text-slate-400">Ván ngắn hơn không được ghi nhận. Game đua thời gian: thời gian hoàn thành không thể nhanh hơn mức này.</p>
                    </div>
                    <div>
                        <label for="game-score_max" class="{{ $label }}">Điểm tối đa tuyệt đối</label>
                        <input id="game-score_max" type="number" name="score_max" min="1" value="{{ old('score_max', $game->score_max) }}" placeholder="không giới hạn" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="game-score_max_per_second" class="{{ $label }}">Tốc độ ghi điểm tối đa (điểm/giây)</label>
                        <input id="game-score_max_per_second" type="number" name="score_max_per_second" min="1" value="{{ old('score_max_per_second', $game->score_max_per_second) }}" placeholder="không giới hạn" class="{{ $input }}">
                        <p class="mt-1 text-xs text-slate-400">Điểm vượt <em>tốc độ × thời gian chơi thực × 1,2</em> sẽ bị đánh dấu nghi vấn. Đặt sát thực tế của game.</p>
                    </div>
                </fieldset>
            </section>

            {{-- Ảnh & video --}}
            <section x-show="tab === 'media'" x-cloak data-tab="media" class="wg-card space-y-5">
                <div class="grid min-w-0 grid-cols-1 items-start gap-4">
                    @if ($game->thumbnailUrl())<x-game-thumb :game="$game" :square="true" class="w-32 rounded-xl" />@endif
                    <div>
                        <label for="game-thumbnail" class="{{ $label }}">Ảnh đại diện vuông (640×640 WebP)</label>
                        <p class="text-xs text-slate-400">Dùng bìa minh họa vuông: nhân vật hoặc vật thể chính chiếm khoảng 2/3 khung, nền sáng đơn giản. Tránh chèn tên game sát mép; tên đã có trên thẻ.</p>
                        <input type="file" id="game-thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="{{ $file }}">
                    </div>
                </div>
                <div>
                    <label for="game-screenshots" class="{{ $label }}">Thêm ảnh chụp màn hình (tối đa 10 ảnh/lần)</label>
                    <input type="file" id="game-screenshots" name="screenshots[]" multiple accept="image/jpeg,image/png,image/webp" class="{{ $file }}">
                </div>
                <div class="grid min-w-0 grid-cols-1 items-start gap-4">
                    @if ($game->previewVideoUrl())
                        <video src="{{ $game->previewVideoUrl() }}" muted loop autoplay playsinline class="w-48 rounded-lg bg-black"></video>
                    @endif
                    <div>
                        <label for="game-preview_video" class="{{ $label }}">Video xem trước khi rê chuột (MP4/WebM, 3–5 giây, ≤ 3 MB)</label>
                        <input id="game-preview_video" type="file" name="preview_video" accept="video/mp4,video/webm" class="{{ $file }}">
                        <p class="mt-1 text-xs text-slate-400">Phát không tiếng, lặp lại khi rê chuột vào thẻ game (máy tính). Game tạo bằng game-template: quay bằng phím F8 khi <code>npm run dev</code>.</p>
                        @if ($game->previewVideoUrl())
                            <label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_preview_video" value="1"> Xoá video xem trước</label>
                        @endif
                    </div>
                </div>
                <div>
                    <label for="game-video_url" class="{{ $label }}">Video giới thiệu (URL file MP4/WebM)</label>
                    <input id="game-video_url" type="url" name="video_url" value="{{ old('video_url', $game->video_url) }}" placeholder="https://…" class="{{ $input }}">
                </div>
            </section>

        </div>

        <aside class="min-w-0 space-y-4">
            @unless ($import)
                <section class="wg-card space-y-3">
                    <h2 class="flex items-center justify-between font-bold">Nguồn game
                        <span class="rounded-md bg-white/10 px-2 py-1 text-xs text-brand-400" x-text="embedded ? 'Iframe' : 'ZIP'"></span>
                    </h2>
                    <x-field name="embed_url" label="Nhúng game từ nguồn ngoài" type="textarea" :value="$game->embed_url"
                             x-on:input="embedded = !!$event.target.value.trim()" placeholder="https://…"
                             hint="Dán URL HTTPS hoặc mã iframe được phép nhúng. Để trống để dùng bản ZIP." />
                    @if ($editing && $game->embed_url)
                        <a href="{{ lroute('games.show', $game) }}" class="block text-sm text-brand-400">Xem thử game ↗</a>
                    @endif
                </section>
            @endunless
            <section class="wg-card space-y-4 bg-linear-to-b from-brand-400/10 to-transparent">
                <fieldset class="min-w-0 space-y-2" x-data="{ mode: @js($publication) }">
                    <legend class="mb-3 font-bold">Xuất bản</legend>
                    @foreach ([
                        'draft' => 'Lưu nháp',
                        'published' => $game->status === GameStatus::Published ? 'Đã xuất bản' : 'Xuất bản ngay',
                        'scheduled' => 'Lên lịch',
                        ...($editing ? ['hidden' => 'Ẩn game'] : []),
                    ] as $key => $text)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-white/10 bg-ink-900/60 px-3 py-3 text-sm font-medium has-checked:border-brand-400/70 has-checked:bg-brand-400/10 has-checked:text-orange-200">
                            <input type="radio" name="status" value="{{ $key }}" x-model="mode" @checked($publication === $key)>
                            {{ $text }}
                        </label>
                    @endforeach
                    <div x-show="mode === 'scheduled'" x-cloak class="pt-2">
                        <label for="published-at" class="{{ $label }}">Ngày và giờ đăng</label>
                        <input id="published-at" type="datetime-local" name="published_at" class="{{ $input }} min-w-0 [color-scheme:dark]"
                               min="{{ now(Game::PUBLICATION_TIMEZONE)->addMinute()->format('Y-m-d\TH:i') }}"
                               value="{{ old('published_at', $scheduleTime?->format('Y-m-d\TH:i')) }}"
                               :required="mode === 'scheduled'" :disabled="mode !== 'scheduled'" aria-describedby="schedule-help">
                        <p id="schedule-help" class="mt-2 text-xs leading-relaxed text-slate-300">
                            Giờ Việt Nam (UTC+7). Game sẽ tự đăng khi đến giờ và có nguồn chơi sẵn sàng.
                            @if ($game->status === GameStatus::Published)
                                <strong class="text-amber-300">Lưu lịch sẽ tạm ẩn game đến giờ đăng.</strong>
                            @endif
                        </p>
                        @error('published_at')<p role="alert" class="mt-1 text-sm text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    @if ($import)
                        <p x-show="mode === 'published'" x-cloak class="text-xs text-slate-300">Tự đăng ngay khi xử lý ZIP thành công.</p>
                    @elseif (! $game->current_version_id && ! $scheduled)
                        <p x-show="!embedded" class="text-xs text-slate-300">Nhập nguồn iframe hoặc lưu nháp để tải bản ZIP trước khi đăng.</p>
                    @endif
                </fieldset>
                <div class="space-y-3 text-sm">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_mobile_friendly" value="1" @checked(old('is_mobile_friendly', $game->is_mobile_friendly))> Chơi được trên điện thoại</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $game->is_featured))> Nổi bật trên trang chủ</label>
                </div>
                <button class="w-full rounded-xl bg-brand-400 px-3 py-3 text-sm font-bold text-black hover:bg-orange-300">{{ $editing ? 'Lưu thay đổi' : ($import ? 'Tạo game + phiên bản đầu tiên' : 'Tạo game') }}</button>
            </section>
        </aside>
    </form>

    {{-- Ảnh chụp màn hình hiện có (form xóa riêng, không lồng form) --}}
    @if ($editing && $game->screenshots->isNotEmpty())
        <section class="wg-card mt-6">
            <h2 class="font-semibold">Ảnh chụp màn hình ({{ $game->screenshots->count() }})</h2>
            <div class="mt-3 flex flex-wrap gap-3">
                @foreach ($game->screenshots as $shot)
                    <div class="relative">
                        <img src="{{ $shot->url() }}" alt="" class="max-h-28 max-w-full rounded-lg" loading="lazy">
                        <form method="POST" action="{{ route('admin.screenshots.destroy', $shot) }}" class="absolute top-1 right-1" onsubmit="return confirm('Xóa ảnh này?')">
                            @csrf @method('DELETE')
                            <button class="grid size-7 place-items-center rounded-full bg-black/70 text-xs hover:bg-rose-600" aria-label="Xóa ảnh">✕</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($editing)
        <form method="POST" action="{{ route('admin.games.destroy', $game->id) }}" class="mt-6 border-t border-white/10 pt-4 text-right" onsubmit="return confirm('Xóa game này khỏi website? (xóa mềm, có thể khôi phục)')">
            @csrf @method('DELETE')
            <button class="text-sm text-rose-300 hover:underline">Xóa game</button>
        </form>
    @endif
@endsection
