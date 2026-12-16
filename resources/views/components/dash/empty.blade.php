{{-- Keadaan kosong yang ramah: apa yang akan muncul di sini dan apa langkah berikutnya (slot = tombol). --}}
@props(['icon' => 'bi-inbox', 'title', 'text' => null])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center text-center gap-3 py-10 px-4']) }}>
    <span class="w-14 h-14 rounded-2xl bg-white/6 text-zinc-400 flex items-center justify-center text-2xl"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
    <p class="font-semibold text-white">{{ $title }}</p>
    @if ($text)
        <p class="max-w-sm text-sm text-zinc-400 leading-relaxed">{{ $text }}</p>
    @endif
    @if (trim((string) $slot) !== '')
        <div class="mt-1 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
