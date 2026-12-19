{{-- Kotak isi dengan judul dan link opsional di pojok kanan atas. --}}
@props(['title' => null, 'href' => null, 'link' => null, 'flush' => false])
<section
    {{ $attributes->merge(['class' => 'rounded-3xl border border-white/8 bg-zinc-900/50 ' . ($flush ? '' : 'p-5 sm:p-6')]) }}>
    @if ($title)
        <div class="flex items-center justify-between gap-3 {{ $flush ? 'px-5 pt-5 sm:px-6 sm:pt-6' : '' }} mb-4">
            <h2 class="text-base font-semibold text-white">{{ $title }}</h2>
            @if ($href)
                <a href="{{ $href }}"
                    class="shrink-0 whitespace-nowrap text-sm text-zinc-400 hover:text-white transition">{{ $link }}
                    <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            @endif
        </div>
    @endif
    {{ $slot }}
</section>
