@php
    // Banner berisi teks yang ikut di-desain ke dalam gambar, jadi tidak bisa diterjemahkan lewat file lang/.
    // Solusinya: satu gambar per bahasa. Letakkan di public/aset/banner/ dengan nama:
    //   banner-id-1600.webp, banner-id-800.webp  (atau cukup banner-id.jpg)
    //   banner-en-1600.webp, banner-en-800.webp  (atau cukup banner-en.jpg)
    // Kalau file bahasa yang dipilih belum ada, otomatis jatuh ke banner-1600.webp / banner.jpg yang lama.
    $bannerLocale = app()->getLocale();
    $bannerPick = function (int $size) use ($bannerLocale): string {
        $candidates = [
            "aset/banner/banner-{$bannerLocale}-{$size}.webp",
            "aset/banner/banner-{$bannerLocale}.jpg",
            "aset/banner/banner-{$size}.webp",
            'aset/banner/banner.jpg',
        ];
        foreach ($candidates as $path) {
            $full = public_path($path);
            if (is_file($full) && filesize($full) > 0) {
                return asset($path);
            }
        }
        return asset('aset/banner/banner.jpg');
    };
    $banner1600 = $bannerPick(1600);
    $banner800 = $bannerPick(800);
    $tickers = (array) __('site.home.ticker');
@endphp
<section class="w-full overflow-hidden" style="padding-top: var(--hh);">
    <div class="mx-auto max-w-400 px-4 md:px-8 lg:px-12 pt-6 pb-12 lg:pt-10 lg:pb-16 flex flex-col gap-8 lg:gap-10">
        {{-- Sambutan: judul besar di kiri, ajakan belanja di kanan --}}
        <div class="grid lg:grid-cols-12 gap-6 lg:gap-10 lg:items-end *:min-w-0">
            <div class="lg:col-span-8 flex flex-col gap-5 items-start">
                <span class="mv-chip bg-hot! border-hot! text-white"><i class="bi bi-stars" aria-hidden="true"></i>{{ __('site.home.hero_kicker') }}</span>
                <h1 class="mv-display mv-h-hero">{{ __('site.home.hero_title') }}</h1>
            </div>
            <div class="lg:col-span-4 flex flex-col gap-5 items-start">
                <p class="text-lg text-muted leading-relaxed">{{ __('site.home.hero_text') }}</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('clothes') }}" class="mv-btn mv-btn--ink min-h-14! px-7!">{{ __('site.home.hero_cta_clothes') }}<i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    <a href="{{ route('accessoris') }}" class="mv-btn mv-btn--ghost min-h-14! px-7!">{{ __('site.home.hero_cta_accessories') }}</a>
                </div>
            </div>
        </div>
        {{-- Banner promo. Banner = elemen LCP, jadi dimuat paling awal. --}}
        <div class="relative">
            <a href="{{ route('clothes') }}" aria-label="{{ __('site.home.banner_cta') }}" class="mv-hero block">
                <img src="{{ $banner1600 }}" srcset="{{ $banner800 }} 800w, {{ $banner1600 }} 1600w" sizes="100vw"
                    alt="{{ __('site.home.banner_alt') }}" width="1600" height="400" loading="eager" fetchpriority="high"
                    decoding="async" class="w-full rounded-4xl object-cover shadow-2xl shadow-ink/20">
            </a>
            <span class="mv-sticker hidden sm:inline-flex absolute -top-4 left-4 lg:left-10 -rotate-6 rounded-2xl bg-white text-ink border border-line px-4 py-2 mv-display text-lg" style="--i:0">{{ __('site.home.sticker_a') }}</span>
            <span class="mv-sticker hidden sm:inline-flex absolute -bottom-4 right-3 lg:right-10 rotate-3 rounded-2xl bg-hot text-white px-4 py-2 mv-display text-lg" style="--i:1">{{ __('site.home.sticker_b') }}</span>
        </div>
    </div>
    {{-- Ticker (animasi CSS murni, ringan) --}}
    <div class="mv-marquee" aria-hidden="true">
        <div class="mv-marquee__track">
            @foreach ([0, 1] as $copy)
                <div class="mv-marquee__group">
                    @foreach ([0, 1] as $rep)
                        @foreach ($tickers as $text)
                            <span>{{ $text }}</span><span class="mv-marquee__ball"></span>
                        @endforeach
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
