@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('content')
    <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl font-extrabold tracking-tight">Tổng quan</h1>
        <a href="{{ route('admin.stats') }}" class="wg-chip">Thống kê chi tiết ↗</a>
    </header>
    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(18rem,1fr)]">
        <section class="wg-card min-w-0 overflow-hidden p-0">
            <div class="bg-linear-to-r from-brand-400/15 to-transparent p-5 sm:p-6">
                <h2 class="mb-4 text-sm font-bold text-brand-400">Hôm nay</h2>
                <dl class="grid grid-cols-3 divide-x divide-white/10">
                    @foreach (['Lượt chơi' => $today['plays'], 'Người chơi' => $today['players'], 'Đăng ký mới' => $today['new_users']] as $label => $value)
                        <div class="flex flex-col-reverse justify-end px-2 first:pl-0 last:pr-0 sm:px-6">
                            <dt class="mt-1 text-xs text-slate-300 sm:text-sm">{{ $label }}</dt>
                            <dd class="text-xl font-extrabold tabular-nums sm:text-3xl">{{ number_format($value, 0, ',', '.') }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
            <div class="border-t border-white/10 p-5 sm:p-6">
                <x-admin.bar-chart :series="$series" label="Lượt chơi (30 ngày qua, toàn site)" :height="280" class="max-sm:[&_figcaption]:flex-col max-sm:[&_svg]:overflow-visible max-sm:[&_text]:text-[24px]" />
                <p class="mt-3 text-xs leading-relaxed text-slate-400">Tổng hợp mỗi đêm. Chạy thủ công với <code>php artisan stats:aggregate --days=30</code></p>
            </div>
        </section>
        <div class="grid gap-5">
            <section class="wg-card">
                <h2 class="flex items-center justify-between font-bold">Việc cần xử lý <span class="text-brand-400">{{ array_sum($todo) }}</span></h2>
                <div class="mt-3 divide-y divide-white/10">
                    @foreach (['comments' => 'Bình luận chờ duyệt', 'scores' => 'Điểm nghi gian lận', 'reports' => 'Báo lỗi chưa xử lý', 'messages' => 'Tin nhắn chưa đọc'] as $key => $label)
                        <a href="{{ route('admin.'.$key.'.index') }}" class="flex items-center gap-3 py-3 text-sm hover:text-brand-400">
                            <span class="min-w-8 rounded-lg py-1 text-center font-bold tabular-nums {{ $todo[$key] ? 'bg-brand-400 text-black' : 'bg-white/5 text-slate-400' }}">{{ $todo[$key] }}</span>
                            {{ $label }} <span class="ml-auto text-slate-400">→</span>
                        </a>
                    @endforeach
                </div>
            </section>
            <div class="grid grid-cols-2 gap-3">
                @foreach (['games' => 'Game đã xuất bản', 'users' => 'Tổng tài khoản'] as $key => $label)
                    <a href="{{ route('admin.'.$key.'.index') }}" class="wg-card p-4 text-xs text-slate-300 hover:ring-brand-400">
                        <span class="float-right text-brand-400">↗</span>
                        <strong class="mb-2 block text-2xl text-white">{{ number_format($totals[$key], 0, ',', '.') }}</strong>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
