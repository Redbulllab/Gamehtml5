@extends('layouts.app')

@section('title', $page->title)
@section('description', $page->description)

@section('content')
    <div class="mx-auto my-4 grid max-w-5xl overflow-hidden rounded-3xl bg-ink-800 ring-1 ring-white/10 md:my-10 md:grid-cols-[2fr_3fr]">
        <header class="flex min-w-0 flex-col items-start gap-4 bg-linear-to-br from-brand-400/15 to-ink-700 p-6 sm:p-9">
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $page->title }}</h1>
            @if ($page->lead)<p class="leading-relaxed text-slate-300">{{ $page->lead }}</p>@endif
            @if ($body)<div class="wg-prose text-sm">{!! $body !!}</div>@endif
            <svg class="my-auto hidden w-full max-w-72 self-center text-brand-400 md:block" viewBox="0 0 280 170" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                <path stroke-dasharray="5 5" d="M2 123C83 130 53 58 30 85S105 168 142 65M200 66Q266 74 258 17"/>
                <g transform="rotate(-12 140 85)"><rect x="79" y="45" width="122" height="82" rx="12" fill="#2b211b"/>
                    <path d="m82 122 58-45 58 45M82 49l58 46 58-46" fill="currentColor" fill-opacity=".24"/>
                    <path d="M140 99l-10-10a6 6 0 0 1 10-7 6 6 0 0 1 10 7Z" fill="currentColor"/>
                </g>
                <path d="M59 35h16m-8-8v16m151 76h20m-10-10v20M176 11v12m-6-6h12"/>
            </svg>
            @if ($email = config('worldgame.legal.email'))
                <a href="mailto:{{ $email }}" class="text-sm font-semibold wrap-anywhere text-brand-400 hover:underline">{{ $email }} ↗</a>
            @endif
        </header>
        <form method="POST" action="{{ route('contact.send') }}" class="min-w-0 space-y-5 p-6 sm:p-9">
            @csrf
            <div class="hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-field name="name" :label="__('Tên của bạn')" :value="auth()->user()?->name" required maxlength="100" autocomplete="name" />
                <x-field name="email" type="email" :label="__('Email')" :value="auth()->user()?->email" required maxlength="255" autocomplete="email" />
            </div>
            <x-field name="subject" :label="__('Tiêu đề')" required maxlength="200" />
            <x-field name="message" type="textarea" :label="__('Nội dung')" required minlength="10" maxlength="5000" rows="6" />
            <button class="rounded-full bg-brand-400 px-6 py-3 text-sm font-bold text-black hover:brightness-110 max-sm:w-full">{{ __('Gửi tin nhắn') }} ↗</button>
        </form>
    </div>
@endsection
