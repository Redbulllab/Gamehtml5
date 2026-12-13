@props(['games'])
{{-- Hàng thẻ game chèn trong bài viết ({{games:a,b}} trong Markdown) --}}
<div class="wg-games not-prose my-6 grid gap-x-2 gap-y-3 md:gap-3 {{ $games->count() >= 3 ? 'grid-cols-3' : 'grid-cols-2' }} {{ $games->count() >= 4 ? 'lg:grid-cols-4' : '' }}">
    @foreach ($games as $game)
        <x-game-card :game="$game" />
    @endforeach
</div>
