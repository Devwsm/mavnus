{{-- Kartu angka. $tone: brand | good | warn | bad | (kosong = netral). Kalau $href diisi, seluruh kartu bisa diklik. --}}
@props(['label', 'value', 'note' => null, 'href' => null, 'icon' => null, 'tone' => ''])
@php
    $tones = [
        'brand' => 'bg-hot/15 text-hot',
        'good' => 'bg-emerald-400/15 text-emerald-300',
        'warn' => 'bg-amber-400/15 text-amber-300',
        'bad' => 'bg-red-500/15 text-red-300',
        '' => 'bg-white/8 text-zinc-300',
    ];
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'flex flex-col gap-3 rounded-3xl border border-white/8 bg-zinc-900/50 p-4 sm:p-5 ' . ($href ? 'transition hover:bg-zinc-900 hover:border-white/15' : '')]) }}>
    <div class="flex items-center justify-between gap-2">
        <span class="min-w-0 text-sm text-zinc-400">{{ $label }}</span>
        @if ($icon)
            <span
                class="w-9 h-9 shrink-0 rounded-xl flex items-center justify-center {{ $tones[$tone] ?? $tones[''] }}"><i
                    class="bi {{ $icon }}" aria-hidden="true"></i></span>
        @endif
    </div>
    <span class="text-3xl font-bold tracking-tight text-white">{{ $value }}</span>
    @if ($note)
        <span class="text-sm text-zinc-500 -mt-1">{{ $note }}</span>
    @endif
    </{{ $tag }}>
