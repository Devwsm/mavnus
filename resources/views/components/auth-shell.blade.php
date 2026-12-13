@props(['heading', 'sub'])
{{-- Kerangka login & daftar: desktop 2 kolom (brand | form), mobile 1 kolom dengan header hitam ringkas. --}}
<section id="main-content" class="grid w-full min-h-dvh bg-white lg:grid-cols-2">
    {{-- Panel brand --}}
    <div class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-black text-white p-12 on-dark">
        <a href="{{ route('home') }}" class="inline-flex w-fit">
            <img src="{{ \App\Support\Img::url('aset/logo/Whisnu-Santika_Logo-2025-White.webp', 'aset/logo/Whisnu-Santika_Logo-2025-White.png') }}"
                width="624" height="89" alt="Whisnu Santika" class="h-7 w-auto">
        </a>
        <div class="flex flex-col gap-8">
            <span class="mv-ball-hero" aria-hidden="true"></span>
            <p class="mv-display text-5xl xl:text-6xl max-w-md">{{ __('auth.tagline') }}</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-white/70 hover:text-white w-fit">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> {{ __('auth.back_to_shop') }}
        </a>
    </div>

    <div class="flex flex-col">
        {{-- Header mobile --}}
        <div class="lg:hidden flex items-center justify-between bg-black text-white h-16 px-4 on-dark">
            <a href="{{ route('home') }}" aria-label="Mavnus">
                <img src="{{ \App\Support\Img::url('aset/logo/Whisnu-Santika_Logo-2025-2-White.webp', 'aset/logo/Whisnu-Santika_Logo-2025-2-White.png') }}"
                    width="416" height="195" alt="Whisnu Santika" class="h-10 w-auto">
            </a>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-white/80 min-h-11 inline-flex items-center">
                {{ __('auth.back_to_shop') }}
            </a>
        </div>

        <div class="flex-1 flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <h1 class="mv-display text-4xl sm:text-5xl">{{ $heading }}</h1>
                <p class="text-muted mt-2 mb-8">{{ $sub }}</p>
                {{ $slot }}
            </div>
        </div>
    </div>
</section>
