{{-- Tombol seragam. Kalau $href diisi jadi link, kalau tidak jadi <button>. $variant: primary | soft | ghost | danger | success --}}
@props(['href' => null, 'variant' => 'soft', 'icon' => null, 'type' => 'button', 'size' => 'md'])
@php
    $variants = [
        'primary' => 'bg-hot text-white hover:bg-hot/85',
        'soft' => 'bg-white/8 text-zinc-100 hover:bg-white/14',
        'ghost' => 'border border-white/12 text-zinc-200 hover:bg-white/6',
        'danger' => 'bg-red-500/12 text-red-300 hover:bg-red-500/20',
        'success' => 'bg-emerald-500 text-zinc-950 hover:bg-emerald-400',
        'light' => 'bg-white text-zinc-950 hover:bg-zinc-200',
    ];
    $sizes = [
        'md' => 'px-5 py-2.5 text-sm',
        'sm' => 'px-3.5 py-2 text-[13px]',
        'lg' => 'px-5 py-3.5 text-base sm:px-6',
    ];
    $class =
        'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full font-semibold transition disabled:opacity-50 ' .
        ($variants[$variant] ?? $variants['soft']) .
        ' ' .
        ($sizes[$size] ?? $sizes['md']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>
        @if ($icon)
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
        @endif{{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>
        @if ($icon)
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
        @endif{{ $slot }}
    </button>
@endif
