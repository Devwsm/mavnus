@props(['heading', 'sub'])
{{-- Kerangka login & daftar: desktop 2 kolom (brand | form), mobile 1 kolom dengan header ringkas. --}}
<section id="main-content" class="grid w-full min-h-dvh bg-ground lg:grid-cols-2">
    {{-- Panel brand --}}
    <div
        class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-cobalt text-white m-3 rounded-4xl p-12 on-dark">
        <a href="{{ route('home') }}" class="inline-flex w-fit z-10">
            <img src="{{ \App\Support\Img::url('aset/logo/Whisnu-Santika_Logo-2025-White.webp', 'aset/logo/Whisnu-Santika_Logo-2025-White.png') }}"
                width="624" height="89" alt="Whisnu Santika" class="h-7 w-auto">
        </a>
        <div class="flex flex-col gap-8 z-10">
            <span class="mv-ball-hero" aria-hidden="true"></span>
            <p class="mv-display text-6xl xl:text-7xl max-w-md">{{ __('auth.tagline') }}</p>
        </div>
        <div class="flex items-center justify-between z-10">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-white/80 hover:text-white w-fit">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> {{ __('auth.back_to_shop') }}
            </a>
            <span
                class="rotate-3 rounded-2xl bg-white text-ink px-4 py-2 mv-display text-lg">{{ __('auth.sticker') }}</span>
        </div>
        <span class="absolute -right-24 -bottom-24 w-96 h-96 rounded-full bg-cobalt-ink" aria-hidden="true"></span>
    </div>
    <div class="flex flex-col">
        {{-- Header mobile --}}
        <div class="lg:hidden flex items-center justify-between h-16 px-4">
            <a href="{{ route('home') }}" aria-label="Mavnus">
                <img src="{{ asset('aset/logo/Whisnu-Santika_Logo-2025-Black.png') }}" width="624" height="89"
                    alt="Whisnu Santika" class="h-5 w-auto sm:h-6">
            </a>
            <a href="{{ route('home') }}" class="mv-chip whitespace-nowrap">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>{{ __('auth.back_to_shop') }}
            </a>
        </div>
        <div class="flex-1 flex items-center justify-center px-5 py-8 sm:px-10">
            <div class="w-full max-w-md mv-panel p-6 sm:p-9">
                <h1 class="mv-display text-4xl sm:text-5xl">{{ $heading }}</h1>
                <p class="text-muted mt-2 mb-8">{{ $sub }}</p>
                {{ $slot }}
            </div>
        </div>
    </div>
</section>
