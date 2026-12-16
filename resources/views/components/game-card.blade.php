@props(['game', 'eager' => false, 'featured' => false])

{{-- Ô game: tên dưới ảnh trên điện thoại, phủ lên ảnh khi rê chuột trên máy tính --}}
<a href="{{ $game->url() }}" {{ $attributes->class([
    'group wg-game-card',
    'md:col-span-2 md:row-span-2' => $featured,
]) }}>
    <x-game-thumb :game="$game" :eager="$eager" square class="max-md:rounded-2xl" />
    <div class="wg-game-caption">
        <span class="block max-md:truncate max-md:text-xs md:line-clamp-2 md:text-sm md:leading-tight md:font-semibold">{{ $game->name }}</span>
    </div>
</a>
