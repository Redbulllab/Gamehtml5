@extends('layouts.app')

@section('title', __('Bảng xếp hạng'))
@section('description', __('Bảng xếp hạng tuần và kỷ lục từng game trên :site. Đăng ký tài khoản miễn phí, chơi game có tính điểm để ghi tên mình lên bảng.', ['site' => config('app.name')]))

@section('content')
    <header class="mb-6 flex flex-wrap items-center justify-between gap-x-5 gap-y-2">
        <h1 class="text-3xl font-extrabold tracking-tight">{{ __('Bảng xếp hạng') }}</h1>
        <span class="flex items-center gap-2 text-sm text-slate-300">
            <svg class="size-4 text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 2v6m10-6v6M3 11h18"/></svg>
            {{ $week->format('d/m') }} – {{ $week->addDays(6)->format('d/m/Y') }}
        </span>
    </header>
    <p class="mb-6 text-sm text-slate-400">{{ __('Bảng xếp hạng tuần và kỷ lục từng game trên :site. Đăng ký tài khoản miễn phí, chơi game có tính điểm để ghi tên mình lên bảng.', ['site' => config('app.name')]) }}</p>
    <section>
        <h2 class="mb-3 text-lg font-bold">{{ __('Chơi nhiều nhất tuần này') }}</h2>
        <ol class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,16rem),1fr))] gap-4">
            @forelse ($popular as $game)
                <li class="min-w-0">
                    <a href="{{ $game->url() }}" class="group relative isolate flex min-h-44 flex-col items-start justify-between overflow-hidden rounded-2xl bg-ink-700 p-5 ring-1 ring-white/10 hover:ring-brand-400 sm:min-h-56">
                        <x-game-thumb :game="$game" :eager="true" class="absolute! inset-0 -z-20 size-full" />
                        <span class="absolute inset-0 -z-10 bg-linear-to-t from-black via-black/50 to-transparent"></span>
                        <span class="rounded-lg px-2.5 py-1 text-sm font-extrabold text-black shadow-sm {{ $loop->first ? 'bg-amber-300' : 'bg-white/90' }}">#{{ $loop->iteration }}</span>
                        <span class="mt-6 text-xl font-extrabold wrap-anywhere text-white sm:text-2xl">{{ $game->name }}</span>
                        <span class="mt-1 flex w-full items-center gap-3 text-sm font-semibold">
                            {{ trans_choice(':count lượt chơi|:count lượt chơi', $game->weekly_plays) }}
                            <span class="h-1 flex-1 rounded-full bg-white/20"><span class="block h-full rounded-full bg-brand-400" style="width: {{ 100 * $game->weekly_plays / $popular->first()->weekly_plays }}%"></span></span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="wg-card col-span-full text-sm text-slate-400">{{ __('Chưa có dữ liệu.') }}</li>
            @endforelse
        </ol>
    </section>

    <div class="mt-6 grid items-start gap-5 lg:grid-cols-2">
        <section class="wg-card">
            <h2 class="text-lg font-bold">{{ __('Người chơi hàng đầu') }}</h2>
            <p class="text-xs text-slate-400">{{ __('Theo tổng điểm kinh nghiệm (XP)') }}</p>
            <ol class="mt-4 divide-y divide-white/10">
                @forelse ($players as $player)
                    <li>
                        <a href="{{ $player->profileUrl() }}" class="flex items-center gap-3 py-3 text-sm font-bold hover:text-brand-400">
                            <span class="w-6 text-center {{ $loop->first ? 'text-amber-300' : 'text-slate-400' }}">{{ $loop->iteration }}</span>
                            <img src="{{ $player->avatarUrl() }}" alt="" class="size-10 rounded-full bg-ink-700 object-cover" loading="lazy" width="40" height="40">
                            <span class="min-w-0 flex-1 truncate">{{ $player->name }}
                                <span class="block text-xs font-normal text-slate-400">{{ __('Cấp :level', ['level' => $player->level]) }}</span>
                            </span>
                            <span class="text-brand-400 tabular-nums">{{ number_format($player->xp, 0, ',', '.') }} XP</span>
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-slate-400">{{ __('Chưa có dữ liệu.') }}</li>
                @endforelse
            </ol>
        </section>

        <section class="wg-card">
            <h2 class="text-lg font-bold">{{ __('Kỷ lục tuần này theo game') }}</h2>
            <div class="mt-2 divide-y divide-white/10 text-sm">
                @forelse ($boards as ['game' => $game, 'top' => $top])
                    <article class="py-4 last:pb-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ $game->url() }}" class="group flex min-w-0 flex-1 basis-40 items-center gap-3 font-bold wrap-anywhere hover:text-brand-400">
                                <x-game-thumb :game="$game" class="w-14 shrink-0 rounded-lg" />
                                {{ $game->name }}
                            </a>
                            <a href="{{ lroute('leaderboards.show', $game) }}" class="text-xs text-brand-400 hover:underline">{{ __('Xem bảng đầy đủ') }} →</a>
                        </div>
                        <ol class="mt-2 space-y-1">
                            @forelse ($top as $row)
                                <li class="flex gap-2">
                                    <span class="text-amber-300">#{{ $row['rank'] }}</span>
                                    <a href="{{ $row['user']->profileUrl() }}" class="flex-1 truncate hover:text-brand-400">{{ $row['user']->name }}</a>
                                    <span class="font-semibold tabular-nums">{{ $game->formatScore($row['score']) }}</span>
                                </li>
                            @empty
                                <li class="text-xs text-slate-400">{{ __('Tuần này chưa có ai ghi điểm.') }}</li>
                            @endforelse
                        </ol>
                    </article>
                @empty
                    <p class="text-slate-400">{{ __('Chưa có dữ liệu.') }}</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
