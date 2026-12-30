@php $blog = $resource === 'blog-categories'; @endphp
<div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-ink-800">
    @foreach ($items->prepend(null) as $item)
        @php
            $form = $resource.'-'.($item?->id ?? 'new');
            $failed = old('_form') === $form;
            $value = fn (string $field, $saved) => $failed ? old($field) : $saved;
            $inUse = $item?->usage_count > 0;
        @endphp
        <form method="POST" action="{{ $item ? route('admin.'.$resource.'.update', $item->id) : route('admin.'.$resource.'.store') }}"
              class="grid grid-cols-[1fr_auto] items-end gap-3 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,0.9fr)_4rem_9.5rem] border-b border-white/5 p-4 last:border-0 {{ $failed ? 'bg-rose-500/10' : ($item ? '' : 'bg-white/[0.03]') }}">
            @csrf
            @if ($item) @method('PUT') @endif
            <input type="hidden" name="_form" value="{{ $form }}">
            @foreach (['vi' => 'Tên tiếng Việt', 'en' => 'Tên tiếng Anh'] as $locale => $title)
                <label class="min-w-0 max-md:col-span-full">
                    <span class="wg-label {{ $item ? 'md:sr-only' : '' }}">{{ $title }}</span>
                    <input name="name_{{ $locale }}" value="{{ $value('name_'.$locale, $item?->getTranslation('name', $locale, false)) }}"
                           @required($blog || $locale === 'vi') maxlength="40" placeholder="{{ $title }}" class="wg-input">
                </label>
            @endforeach
            <label class="min-w-0 max-md:col-span-full">
                <span class="wg-label {{ $item ? 'md:sr-only' : '' }}">Slug</span>
                <input name="slug" value="{{ $value('slug', $item?->slug) }}" maxlength="80" placeholder="Tự tạo"
                       @readonly($blog && $inUse) class="wg-input read-only:border-transparent read-only:bg-transparent read-only:text-slate-400">
            </label>
            <span class="self-center text-sm text-slate-400 tabular-nums">
                @if ($item)
                    @if ($blog && $inUse)
                        <a href="{{ route('admin.blog.index', ['category' => $item->slug]) }}" class="text-brand-400 hover:underline">{{ $item->usage_count }} {{ $unit }}</a>
                    @else
                        {{ $item->usage_count }} {{ $unit }}
                    @endif
                @endif
            </span>
            <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                @if ($item && ! $inUse)
                    <button form="delete-{{ $form }}" class="rounded-lg px-3 py-2 text-sm text-rose-300 hover:bg-rose-500/10">Xóa</button>
                @endif
                <button @class(['rounded-lg px-3 py-2 text-sm font-semibold', 'bg-ink-700 hover:bg-white/15' => $item, 'bg-brand-400 text-black hover:bg-orange-300' => ! $item])>{{ $item ? 'Lưu' : '+ Thêm '.$label }}</button>
            </div>
        </form>
        @if ($item && ! $inUse)
            <form id="delete-{{ $form }}" method="POST" action="{{ route('admin.'.$resource.'.destroy', $item->id) }}"
                  onsubmit="return confirm('Xóa {{ $label }} {{ $item->slug }}?')" class="hidden">@csrf @method('DELETE')</form>
        @endif
    @endforeach
</div>
