@extends('layouts.admin')

@section('title', 'Phiên bản – '.$game->getTranslation('name', 'vi'))

@section('content')
    <a href="{{ route('admin.games.index') }}" class="text-sm text-slate-400 hover:text-brand-400">← Danh sách game</a>
    <header class="my-5 flex flex-wrap items-center gap-4">
        <x-game-thumb :game="$game" :square="true" class="w-16 shrink-0 rounded-2xl" />
        <div class="min-w-0 flex-1 basis-40">
            <p class="mb-1 text-xs font-bold tracking-wider text-brand-400 uppercase">Phiên bản game</p>
            <h1 class="text-xl font-extrabold wrap-anywhere sm:text-2xl">{{ $game->getTranslation('name', 'vi') }}</h1>
        </div>
        <a href="{{ route('admin.games.edit', $game->id) }}" class="wg-chip">Sửa game</a>
    </header>

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(20rem,2fr)_minmax(0,3fr)]">
        <form method="POST" action="{{ route('admin.games.versions.store', $game->id) }}" enctype="multipart/form-data"
              x-data="gameUploader" x-on:submit.prevent="submit($el)" class="wg-card min-w-0 space-y-4 text-sm">
            @csrf
            <h2 class="text-lg font-bold">Tải phiên bản mới</h2>
            <label class="relative flex flex-col items-center gap-2 rounded-xl border border-dashed border-brand-400/50 bg-brand-400/5 px-3 py-6 text-center hover:bg-brand-400/10 focus-within:ring-2 focus-within:ring-brand-400">
                <svg class="size-8 text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 17a5 5 0 0 1 0-10 7 7 0 0 1 13 2 4 4 0 0 1-1 8M12 21V10m-4 4 4-4 4 4"/></svg>
                <span class="font-semibold wrap-anywhere" x-text="filename || 'Chọn hoặc thả tệp ZIP vào đây'">Chọn tệp ZIP</span>
                <span class="text-xs text-slate-400">Chứa index.html · Tối đa {{ config('worldgame.games.upload.max_mb') }} MB</span>
                <input type="file" name="package" accept=".zip,application/zip" required aria-label="Chọn tệp ZIP"
                       x-on:change="filename = $el.files[0]?.name || ''" class="absolute inset-0 size-full cursor-pointer opacity-0">
            </label>
            <label class="block">Nhãn phiên bản <span class="text-xs text-slate-400">(tùy chọn)</span>
                <input name="label" maxlength="50" placeholder="1.0.0" class="wg-input mt-1.5">
            </label>
            <label class="block">Ghi chú thay đổi
                <textarea name="changelog" rows="3" maxlength="2000" class="wg-input mt-1.5"></textarea>
            </label>
            <label class="flex items-start gap-2">
                <input type="checkbox" name="sync_info" value="1" class="mt-1 shrink-0 accent-brand-400">
                <span>Cập nhật thông tin từ <code>wg-game.json</code>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-400">Tệp này không bắt buộc. Khi chọn, thông tin được cập nhật ngay lúc tải lên, trừ slug và trạng thái.</span>
                </span>
            </label>
            <p role="alert" class="wrap-anywhere whitespace-pre-line text-rose-300" x-show="error" x-text="error" x-cloak></p>
            <progress class="w-full accent-brand-400" x-show="busy" x-cloak :value="progress" max="100" aria-label="Tiến độ tải lên"></progress>
            <button :disabled="busy" class="wg-chip w-full bg-brand-400 text-black hover:bg-orange-300" x-text="busy ? 'Đang tải ' + progress + '%' : 'Tải lên'">Tải lên</button>
        </form>

        <section class="wg-card min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-bold">Lịch sử phiên bản <span class="text-slate-400">({{ $game->versions->count() }})</span></h2>
                @if ($game->currentVersion)
                    <form method="POST" action="{{ route('admin.games.rollback', $game->id) }}" onsubmit="return confirm('Quay lại phiên bản sẵn sàng liền trước?')">
                        @csrf
                        <button class="text-sm font-medium text-amber-300 hover:underline">↶ Quay lại bản trước</button>
                    </form>
                @endif
            </div>
            <p class="mt-2 text-sm text-slate-400">Khi bản mới sẵn sàng, chọn <strong>Chơi thử</strong> rồi <strong>Kích hoạt</strong> để thay bản đang chạy.</p>
            <ol class="mt-6 ml-2 border-l border-white/15">
                @forelse ($game->versions as $version)
                    @php $isCurrent = $game->current_version_id === $version->id; @endphp
                    <li class="relative pb-5 pl-5 last:pb-0" @if ($version->status->value === 'processing') x-data="versionPoller('{{ route('admin.versions.status', $version) }}')" @endif>
                        <span class="absolute top-5 -left-1.5 size-3 rounded-full ring-4 ring-ink-800 {{ $isCurrent ? 'bg-emerald-400' : 'bg-slate-500' }}"></span>
                        <div class="space-y-3 rounded-xl p-4 text-sm wrap-anywhere {{ $isCurrent ? 'bg-emerald-400/5 ring-1 ring-emerald-400/30' : 'bg-white/5' }}">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold">#{{ $version->version_number }} @if ($version->label) · {{ $version->label }}@endif</h3>
                                @if ($isCurrent)<span class="rounded-md bg-emerald-300 px-2 py-1 text-xs font-bold text-black">Đang chạy</span>@endif
                                @switch($version->status->value)
                                    @case('ready') <span class="text-xs text-emerald-300">Sẵn sàng</span> @break
                                    @case('processing') <span class="text-xs text-amber-300">Đang xử lý…</span> @break
                                    @default <span class="text-xs text-rose-300">Lỗi</span>
                                @endswitch
                            </div>
                            <p class="text-xs leading-relaxed text-slate-400">{{ $version->created_at->format('d/m/Y H:i') }} · {{ $version->uploader?->name ?? 'CLI' }} · {{ $version->file_count }} tệp · {{ number_format($version->size_bytes / 1048576, 2) }} MB</p>
                            @if ($version->changelog)<p class="whitespace-pre-line text-slate-300">{{ $version->changelog }}</p>@endif
                            @if ($version->error_message)<pre class="whitespace-pre-wrap text-xs text-rose-300">{{ $version->error_message }}</pre>@endif
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($version->isReady())
                                    <a href="{{ route('admin.versions.preview', $version) }}" target="_blank" rel="noopener" class="wg-chip h-9 text-xs">▷ Chơi thử</a>
                                    @unless ($isCurrent)
                                        <form method="POST" action="{{ route('admin.versions.activate', $version) }}">
                                            @csrf
                                            <button class="wg-chip h-9 bg-emerald-300 text-xs text-black hover:bg-emerald-200">Kích hoạt</button>
                                        </form>
                                    @endunless
                                @endif
                                @unless ($isCurrent)
                                    <form method="POST" action="{{ route('admin.versions.destroy', $version) }}" class="ml-auto" onsubmit="return confirm('Xóa vĩnh viễn phiên bản #{{ $version->version_number }} và toàn bộ file?')">
                                        @csrf @method('DELETE')
                                        <button class="px-2 py-2 text-xs text-rose-300 hover:underline">Xóa</button>
                                    </form>
                                @endunless
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="pl-4 text-sm text-slate-400">Chưa có phiên bản nào. Hãy tải lên tệp ZIP đầu tiên.</li>
                @endforelse
            </ol>
        </section>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('gameUploader', () => ({
                filename: '', busy: false, progress: 0, error: '',
                async submit(form) {
                    this.busy = true; this.progress = 0; this.error = '';
                    try {
                        await window.axios.post(form.action, new FormData(form), {
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            onUploadProgress: (e) => { this.progress = e.total ? Math.round(e.loaded * 100 / e.total) : 0; },
                        });
                        window.location.reload();
                    } catch (err) {
                        const data = err.response?.data;
                        this.error = data?.errors ? Object.values(data.errors).flat().join('\n') : (data?.message || 'Tải lên thất bại.');
                        this.busy = false;
                    }
                },
            }));

            // Tự tải lại trang khi phiên bản xử lý xong
            Alpine.data('versionPoller', (url) => ({
                init() {
                    const timer = setInterval(async () => {
                        const { data } = await window.axios.get(url);
                        if (data.status !== 'processing') { clearInterval(timer); window.location.reload(); }
                    }, 2000);
                },
            }));
        });
    </script>
@endsection
