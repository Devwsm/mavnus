{{-- Foto kecil produk. $path = path di disk public; kosong = kotak polos dengan ikon. --}}
@props(['path' => null, 'alt' => '', 'size' => 'w-12 h-12'])
<div {{ $attributes->merge(['class' => "{$size} shrink-0 overflow-hidden rounded-xl bg-white/6 flex items-center justify-center text-zinc-600"]) }}>
    @if ($path)
        <img src="{{ Storage::url($path) }}" alt="{{ $alt }}" loading="lazy" class="h-full w-full object-cover">
    @else
        <i class="bi bi-image" aria-hidden="true"></i>
    @endif
</div>
