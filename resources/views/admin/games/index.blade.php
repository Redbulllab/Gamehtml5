@extends('layouts.admin')

@section('title', 'Game')

@section('content')
    @php $statuses = ['draft' => 'Nháp', 'scheduled' => 'Đã lên lịch', 'published' => 'Đã xuất bản', 'hidden' => 'Đã ẩn']; @endphp
    <header class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="flex items-center gap-3 text-2xl font-extrabold tracking-tight sm:text-3xl">
            Thư viện game <span class="rounded-lg bg-white/10 px-2.5 py-1 text-sm tabular-nums">{{ $games->total() }}</span>
        </h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.games.create') }}" class="wg-chip">+ Thêm game</a>
            <a href="{{ route('admin.games.import') }}" class="wg-chip bg-brand-400 text-black hover:bg-orange-300">
                <svg class="size-4" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V3m-6 6 6-6 6 6M3 15v5h18v-5"/></svg>
                Thêm game từ ZIP
            </a>
        </div>
    </header>
    <form role="search" class="my-6 flex flex-wrap items-center gap-3 border-y border-white/10 py-4">
        <div class="relative min-w-0 flex-1 basis-64">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên hoặc slug…" aria-label="Tìm game" class="wg-input h-11 bg-ink-800 pr-12">
            <button aria-label="Tìm kiếm" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 hover:text-brand-400">
                <svg class="size-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
            </button>
        </div>
        <select name="status" aria-label="Lọc theo trạng thái" class="wg-input h-11 w-auto bg-ink-800 max-sm:grow" onchange="this.form.submit()">
            <option value="">Mọi trạng thái</option>
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @if (request()->filled('q') || request()->filled('status'))
            <a href="{{ route('admin.games.index') }}" class="text-sm text-brand-400 hover:underline">Xóa bộ lọc</a>
        @endif
    </form>

    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,20rem),1fr))] gap-4">
        @forelse ($games as $game)
            @php $name = $game->getTranslation('name', 'vi'); @endphp
            <article class="wg-card flex min-w-0 flex-col gap-4 p-4 text-sm ring-white/10 transition hover:ring-brand-400/50">
                <div class="flex items-center gap-3">
                    <x-game-thumb :game="$game" :square="true" class="w-16 shrink-0 rounded-xl sm:w-20" />
                    <div class="min-w-0 flex-1">
                        <h2 class="font-bold wrap-anywhere sm:text-base">
                            @if ($game->is_featured)<span class="text-amber-300" title="Nổi bật">★</span>@endif
                            <a href="{{ route('admin.games.edit', $game->id) }}" class="hover:text-brand-400">{{ $name }}</a>
                        </h2>
                        <p class="mt-1 truncate text-xs text-slate-400" title="/{{ $game->slug }}">/{{ $game->slug }}</p>
                    </div>
                    @if ($game->isPlayable())
                        <a href="{{ $game->url('vi') }}" target="_blank" rel="noopener" class="grid size-8 shrink-0 place-items-center self-start rounded-full bg-white/5 text-slate-300 hover:text-brand-400" aria-label="Xem {{ $name }} trên website" title="Xem trên website">↗</a>
                    @endif
                </div>
                @if ($game->status->value === 'scheduled')
                    <a href="{{ route('admin.games.edit', $game->id) }}#published-at" class="text-xs text-sky-300 hover:underline">
                        {{ $game->published_at->isFuture() ? 'Đăng lúc '.$game->published_at->timezone(\App\Models\Game::PUBLICATION_TIMEZONE)->format('H:i d/m/Y').' (UTC+7)' : 'Đang chờ xuất bản' }} · Sửa lịch
                    </a>
                @endif
                <dl class="mt-auto grid grid-cols-[1.5fr_1fr_1fr] gap-2 border-y border-white/10 py-3 text-xs text-slate-400 [&_dd]:mt-1 [&_dd]:font-semibold [&_dd]:text-slate-100">
                    <div class="min-w-0">
                        <dt>Nguồn chạy</dt>
                        <dd class="wrap-anywhere">
                            @if ($game->embed_url)
                                Iframe ngoài
                            @elseif ($version = $game->currentVersion)
                                #{{ $version->version_number }} @if ($version->label) · {{ $version->label }}@endif
                            @else
                                Chưa có
                            @endif
                        </dd>
                    </div>
                    <div><dt>Phiên bản</dt><dd>{{ $game->versions_count }}</dd></div>
                    <div class="text-right"><dt>Lượt chơi</dt><dd>{{ number_format($game->plays_count, 0, ',', '.') }}</dd></div>
                </dl>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <form method="POST" action="{{ route('admin.games.status', $game->id) }}" class="mr-auto">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" aria-label="Trạng thái của {{ $name }}"
                                @class(['h-9 cursor-pointer rounded-lg px-2 font-medium [&_option]:bg-ink-800 [&_option]:text-white',
                                    'bg-emerald-400/10 text-emerald-300' => $game->status->value === 'published',
                                    'bg-sky-400/10 text-sky-300' => $game->status->value === 'scheduled',
                                    'bg-amber-400/10 text-amber-300' => $game->status->value === 'draft',
                                    'bg-white/10 text-slate-300' => $game->status->value === 'hidden'])>
                            @foreach ($statuses as $key => $label)
                                @if ($key !== 'scheduled' || $game->status->value === 'scheduled')
                                    <option value="{{ $key }}" @disabled($key === 'scheduled') @selected($game->status->value === $key)>{{ $label }}</option>
                                @endif
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.games.edit', $game->id) }}" class="px-2 py-2 font-semibold hover:text-brand-400">Sửa</a>
                    <a href="{{ route('admin.games.versions.index', $game->id) }}" class="rounded-lg bg-white/10 px-3 py-2.5 font-semibold hover:bg-white/15">Phiên bản</a>
                </div>
            </article>
        @empty
            <p class="wg-card col-span-full py-12 text-center text-slate-400">Không tìm thấy game phù hợp.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $games->links() }}</div>
@endsection
