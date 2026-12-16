{{-- Judul halaman: judul besar, keterangan singkat, tombol kembali (opsional), dan tombol aksi di kanan (slot "actions"). --}}
@props(['title', 'subtitle' => null, 'back' => null, 'backLabel' => 'Kembali'])
<header class="flex flex-wrap items-end justify-between gap-4 pb-6">
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="inline-flex items-center gap-1.5 text-sm text-zinc-400 hover:text-white mb-3 transition">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> {{ $backLabel }}
            </a>
        @endif
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 max-w-2xl text-zinc-400 leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</header>
